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

class UtilisateurController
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

    public function profil(): void
    {
        SessionHelper::init();

        $id = SessionHelper::getId();
        if ($id === null) {
            $this->app->redirect('/login');
            return;
        }

        $utilisateur = $this->utilisateurModel->findById($id);
        if ($utilisateur === null) {
            SessionHelper::destroy();
            $this->app->redirect('/login');
            return;
        }

        $this->app->render('utilisateur/profil', [
            'utilisateur' => $utilisateur,
        ]);
    }

    public function updateProfil(): void
    {
        SessionHelper::init();

        $id = SessionHelper::getId();
        if ($id === null) {
            $this->app->redirect('/login');
            return;
        }

        $nom      = $_POST['nom'] ?? '';
        $prenom   = $_POST['prenom'] ?? '';
        $email    = $_POST['email'] ?? '';

        $errors = ValidationHelper::required($_POST, ['nom', 'prenom', 'email']);
        $emailError = ValidationHelper::email($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        if ($this->utilisateurModel->emailExists($email, $id)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if (!empty($errors)) {
            FlashHelper::set('error', 'Veuillez corriger les erreurs.');
            $this->app->redirect('/profil');
            return;
        }

        $this->utilisateurModel->update((int)$id, [
            'nom'     => $nom,
            'prenom'  => $prenom,
            'email'   => $email,
        ]);

        $utilisateur = $this->utilisateurModel->findById($id);
        SessionHelper::updateUser($utilisateur);

        FlashHelper::set('success', 'Ton profil a été mis à jour avec succès.');
        $this->app->redirect('/profil');
    }

    public function changePassword(): void
    {
        SessionHelper::init();

        $id = SessionHelper::getId();
        if ($id === null) {
            $this->app->redirect('/login');
            return;
        }

        $ancien     = $_POST['ancien'] ?? '';
        $nouveau    = $_POST['nouveau'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        $utilisateur = $this->utilisateurModel->findByIdWithPassword($id);
        if ($utilisateur === null || !password_verify($ancien, $utilisateur['mot_de_passe'])) {
            FlashHelper::set('error', 'L\'ancien mot de passe est incorrect.');
            $this->app->redirect('/profil');
            return;
        }

        $passwordError = ValidationHelper::passwordLength($nouveau, 8);
        if ($passwordError !== null) {
            FlashHelper::set('error', $passwordError);
            $this->app->redirect('/profil');
            return;
        }

        $confirmError = ValidationHelper::confirmPassword($nouveau, $confirmation);
        if ($confirmError !== null) {
            FlashHelper::set('error', $confirmError);
            $this->app->redirect('/profil');
            return;
        }

        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $this->utilisateurModel->changePassword((int)$id, $hash);

        FlashHelper::set('success', 'Mot de passe modifié avec succès.');
        $this->app->redirect('/profil');
    }

    public function parametres(): void
    {
        SessionHelper::init();

        $id = SessionHelper::getId();
        if ($id === null) {
            $this->app->redirect('/login');
            return;
        }

        $parametres = $this->parametreModel->findByUtilisateur($id);

        $this->app->render('utilisateur/parametres', [
            'parametres' => $parametres,
        ]);
    }

    public function updateParametres(): void
    {
        SessionHelper::init();

        $id = SessionHelper::getId();
        if ($id === null) {
            $this->app->redirect('/login');
            return;
        }

        $langue = $_POST['langue'] ?? 'fr';
        $notifications = isset($_POST['notifications']) ? 1 : 0;

        $this->parametreModel->update((int)$id, [
            'langue'         => $langue,
            'notifications'  => $notifications,
        ]);

        FlashHelper::set('success', 'Tes paramètres ont été enregistrés.');
        $this->app->redirect('/parametres');
    }

    public function adminListe(): void
    {
        SessionHelper::init();

        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
        }

        $search = $_GET['search'] ?? null;
        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $utilisateurs = $this->utilisateurModel->all($search, $offset, $limit);
        $total = $this->utilisateurModel->countAll($search);
        $pages = ceil($total / $limit);
        $summary = $this->utilisateurModel->accountSummary();

        $this->app->render('utilisateur/admin_liste', [
            'utilisateurs' => $utilisateurs,
            'search'       => $search,
            'page'         => $page,
            'pages'        => $pages,
            'total'        => $total,
            'summary'      => $summary,
        ]);
    }

    public function adminDetail(int|string $id): void
    {
        $id = (int)$id;
        SessionHelper::init();

        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
        }

        $utilisateur = $this->utilisateurModel->findById($id);
        if ($utilisateur === null) {
            $this->app->halt(404, $this->app->view()->fetch('erreur/404'));
        }

        $this->app->render('utilisateur/admin_edit', [
            'u' => $utilisateur,
        ]);
    }

    public function adminUpdate(int|string $id): void
    {
        $id = (int)$id;
        SessionHelper::init();

        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
        }

        $nom     = $_POST['nom'] ?? '';
        $prenom  = $_POST['prenom'] ?? '';
        $email   = $_POST['email'] ?? '';

        $errors = ValidationHelper::required($_POST, ['nom', 'prenom', 'email']);
        $emailError = ValidationHelper::email($email);
        if ($emailError !== null) {
            $errors['email'] = $emailError;
        }

        if ($this->utilisateurModel->emailExists($email, $id)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if (!empty($errors)) {
            FlashHelper::set('error', 'Veuillez corriger les erreurs.');
            $this->app->redirect('/admin/utilisateurs/' . $id);
            return;
        }

        $actorId = (int)SessionHelper::getId();

        $this->utilisateurModel->update((int)$id, [
            'nom'  => $nom,
            'prenom' => $prenom,
            'email' => $email,
        ]);
        $this->journalModel->log($actorId, 'UTILISATEUR_MODIFIE', 'Modification du profil #' . $id);

        FlashHelper::set('success', 'Utilisateur mis à jour.');
        $this->app->redirect('/admin/utilisateurs/' . $id);
    }

    public function adminChangeRole(int|string $id): void
    {
        $id = (int)$id;
        SessionHelper::init();
        $actorId = (int)SessionHelper::getId();
        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
        }

        $role = (string)($_POST['role'] ?? '');
        $result = $this->utilisateurModel->changeRoleSafely($id, $role, $actorId);
        if ($result !== 'ok') {
            $messages = [
                'invalid_role' => 'Le rôle sélectionné est invalide.',
                'self_change' => 'Vous ne pouvez pas modifier votre propre rôle.',
                'last_admin' => 'Impossible de rétrograder le dernier administrateur actif.',
                'not_found' => 'Cet utilisateur n’existe plus.',
            ];
            FlashHelper::set('error', $messages[$result] ?? 'Le rôle n’a pas pu être modifié.');
            $this->app->redirect('/admin/utilisateurs/' . $id);
            return;
        }

        $this->journalModel->log($actorId, 'ROLE_MODIFIE', 'Utilisateur #' . $id . ' → ' . $role);
        FlashHelper::set('success', 'Rôle utilisateur mis à jour.');
        $this->app->redirect('/admin/utilisateurs/' . $id);
    }

    public function desactiver(int|string $id): void
    {
        $id = (int)$id;
        SessionHelper::init();

        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
        }

        $me = SessionHelper::getId();
        if ($me !== null && $me === $id) {
            FlashHelper::set('error', 'Vous ne pouvez pas désactiver votre propre compte.');
            $this->app->redirect('/admin/utilisateurs');
            return;
        }

        $result = $this->utilisateurModel->setActiveSafely($id, false, (int)$me);
        if ($result !== 'ok') {
            FlashHelper::set('error', $result === 'last_admin'
                ? 'Impossible de désactiver le dernier administrateur actif.'
                : 'Ce compte ne peut pas être désactivé.');
            $this->app->redirect('/admin/utilisateurs');
            return;
        }
        $this->journalModel->log((int)$me, 'COMPTE_DESACTIVE', 'Utilisateur #' . $id);
        FlashHelper::set('success', 'Compte désactivé.');
        $this->app->redirect('/admin/utilisateurs');
    }

    public function reactiver(int|string $id): void
    {
        $id = (int)$id;
        SessionHelper::init();

        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
        }

        $me = (int)SessionHelper::getId();
        $result = $this->utilisateurModel->setActiveSafely($id, true, $me);
        if ($result !== 'ok') {
            FlashHelper::set('error', 'Ce compte n’a pas pu être réactivé.');
            $this->app->redirect('/admin/utilisateurs');
            return;
        }
        $this->journalModel->log($me, 'COMPTE_REACTIVE', 'Utilisateur #' . $id);
        FlashHelper::set('success', 'Compte réactivé.');
        $this->app->redirect('/admin/utilisateurs');
    }
}
