<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\helpers\ValidationHelper;
use app\models\ParametreModel;
use app\models\UtilisateurModel;
use app\models\JournalModel;
use flight\Engine;

class AuthController
{
    protected Engine $app;
    protected UtilisateurModel $utilisateurModel;
    protected ParametreModel $parametreModel;
    protected JournalModel $journalModel;

    public function __construct(Engine $app, UtilisateurModel $utilisateurModel, ParametreModel $parametreModel, JournalModel $journalModel)
    {
        $this->app = $app;
        $this->utilisateurModel = $utilisateurModel;
        $this->parametreModel = $parametreModel;
        $this->journalModel = $journalModel;
    }

    public function login(): void
    {
        $this->app->render('authentification/login');
    }

    public function doLogin(): void
    {
        $email    = $_POST['email'] ?? '';
        $password = $_POST['mot_de_passe'] ?? '';

        $errors = [];

        if ($email === '') {
            $errors['email'] = 'L\'adresse e-mail est obligatoire.';
        }
        if ($password === '') {
            $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        }

        if (!empty($errors)) {
            FlashHelper::set('error', 'Veuillez remplir tous les champs.');
            $this->app->redirect('/login');
            return;
        }

        $utilisateur = $this->utilisateurModel->findByEmail($email);

        if ($utilisateur === null || !password_verify($password, $utilisateur['mot_de_passe'])) {
            $this->journalModel->recordLoginFailure((string)$email);
            FlashHelper::set('error', 'Identifiants incorrects.');
            $this->app->redirect('/login');
            return;
        }

        if ($utilisateur['actif'] === '0' || $utilisateur['actif'] === 0) {
            $this->journalModel->recordLoginFailure((string)$email);
            FlashHelper::set('error', 'Votre compte est désactivé. Contactez un administrateur.');
            $this->app->redirect('/login');
            return;
        }

        SessionHelper::setUser($utilisateur);
        FlashHelper::set('success', 'Connexion réussie.');
        $this->app->redirect('/dashboard');
    }

    public function register(): void
    {
        $this->app->render('authentification/register');
    }

    public function doRegister(): void
    {
        $nom         = $_POST['nom'] ?? '';
        $prenom      = $_POST['prenom'] ?? '';
        $email       = $_POST['email'] ?? '';
        $password    = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        $errors = ValidationHelper::required($_POST, ['nom', 'prenom', 'email', 'mot_de_passe', 'confirmation']);

        $emailError = ValidationHelper::email($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        if ($this->utilisateurModel->emailExists($email)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        $passwordError = ValidationHelper::passwordLength($password, 8);
        if ($passwordError !== null) {
            $errors['mot_de_passe'] = $passwordError;
        }

        $confirmError = ValidationHelper::confirmPassword($password, $confirmation);
        if ($confirmError !== null) {
            $errors['confirmation'] = $confirmError;
        }

        if (!empty($errors)) {
            FlashHelper::set('error', 'Veuillez corriger les erreurs dans le formulaire.');
            $this->app->redirect('/inscription');
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $id = $this->utilisateurModel->create([
            'nom'      => $nom,
            'prenom'   => $prenom,
            'email'    => $email,
            'mot_de_passe' => $hash,
        ]);

        $this->parametreModel->createDefault($id);

        FlashHelper::set('success', 'Compte créé avec succès. Vous pouvez vous connecter.');
        $this->app->redirect('/login');
    }

    public function forgotPassword(): void
    {
        $this->app->render('authentification/forgot_password');
    }

    public function doForgotPassword(): void
    {
        $email = $_POST['email'] ?? '';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            FlashHelper::set('error', 'Adresse e-mail invalide.');
            $this->app->redirect('/mot-de-passe-oublie');
            return;
        }

        $utilisateur = $this->utilisateurModel->findByEmail($email);

        if ($utilisateur !== null) {
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', time() + 3600);

            $this->app->db()->prepare(
                'INSERT INTO PASSWORD_RESET (email, token, expires_at) VALUES (:email, :token, :expires)
                 ON CONFLICT(email) DO UPDATE SET token = excluded.token, expires_at = excluded.expires_at'
            )->execute([
                ':email'  => $email,
                ':token'  => $token,
                ':expires' => $expires,
            ]);

            // Local fallback: afficher le token pour tester sans service email
            FlashHelper::set('info', 'Lien de réinitialisation (local) : /reinitialiser-mot-de-passe?token=' . $token);
        } else {
            FlashHelper::set('info', 'Si un compte correspond à cette adresse, un lien de réinitialisation a été généré.');
        }
        $this->app->redirect('/login');
    }

    public function resetPassword(): void
    {
        $this->app->render('authentification/reset_password');
    }

    public function doResetPassword(): void
    {
        $token       = $_POST['token'] ?? '';
        $password    = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        // Version locale : le token est passé en paramètre GET depuis le lien
        if ($token === '') {
            $token = $_GET['token'] ?? '';
        }

        if ($token === '') {
            FlashHelper::set('error', 'Jeton de réinitialisation manquant.');
            $this->app->redirect('/login');
            return;
        }

        // Récupérer l'email associé au token (table PASSWORD_RESET)
        $stmt = $this->app->db()->prepare(
            'SELECT email, expires_at FROM PASSWORD_RESET WHERE token = :token'
        );
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch();

        if ($row === false || $row === null) {
            FlashHelper::set('error', 'Jeton invalide.');
            $this->app->redirect('/login');
            return;
        }

        if (strtotime($row['expires_at']) < time()) {
            FlashHelper::set('error', 'Le jeton a expiré.');
            $this->app->redirect('/login');
            return;
        }

        $passwordError = ValidationHelper::passwordLength($password, 8);
        if ($passwordError !== null) {
            FlashHelper::set('error', $passwordError);
            $this->app->redirect('/reinitialiser-mot-de-passe?token=' . $token);
            return;
        }

        $confirmError = ValidationHelper::confirmPassword($password, $confirmation);
        if ($confirmError !== null) {
            FlashHelper::set('error', $confirmError);
            $this->app->redirect('/reinitialiser-mot-de-passe?token=' . $token);
            return;
        }

        $utilisateur = $this->utilisateurModel->findByEmail($row['email']);
        if ($utilisateur === null) {
            FlashHelper::set('error', 'Utilisateur introuvable.');
            $this->app->redirect('/login');
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $this->utilisateurModel->changePassword((int)$utilisateur['id'], $hash);

        $this->app->db()->prepare('DELETE FROM PASSWORD_RESET WHERE token = :token')
            ->execute([':token' => $token]);

        FlashHelper::set('success', 'Mot de passe réinitialisé. Vous pouvez vous connecter.');
        $this->app->redirect('/login');
    }

    public function logout(): void
    {
        SessionHelper::destroy();
        SessionHelper::init();
        FlashHelper::set('info', 'Vous avez été déconnecté.');
        $this->app->redirect('/login');
    }
}
