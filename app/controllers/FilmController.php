<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\models\CategorieModel;
use app\models\FilmModel;
use flight\Engine;

class FilmController extends BaseController
{
    protected Engine $app;
    protected FilmModel $filmModel;
    protected CategorieModel $categorieModel;

    public function __construct(Engine $app, FilmModel $filmModel, CategorieModel $categorieModel)
    {
        $this->app = $app;
        $this->filmModel = $filmModel;
        $this->categorieModel = $categorieModel;
    }

    private function ensureAuth(): ?array
    {
        SessionHelper::init();
        $user = SessionHelper::getUser();
        if (!$user) {
            $this->app->redirect('/login');
            return null;
        }
        return $user;
    }

    public function index(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $filters = [
            'q'         => $_GET['q'] ?? '',
            'type'      => $_GET['type'] ?? '',
            'statut'    => $_GET['statut'] ?? '',
            'categorie' => $_GET['categorie'] ?? '',
            'tri'       => $_GET['tri'] ?? 'date_desc',
        ];

        $page = max(1, (int)($_GET['page'] ?? 1));
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $isManager = in_array($user['role'] ?? '', ['GESTIONNAIRE', 'ADMIN'], true);
        if ($isManager) {
            $films = $this->filmModel->findAllByUser((int)$user['id'], $filters, $limit, $offset);
            $total = $this->filmModel->countByUser((int)$user['id'], $filters);
        } else {
            $filters = ['q' => $filters['q'], 'categorie' => $filters['categorie']];
            $films = $this->filmModel->purchasedByUser((int)$user['id'], $filters, $limit, $offset);
            $total = $this->filmModel->countPurchasedByUser((int)$user['id'], $filters);
        }
        $pages = max(1, (int)ceil($total / $limit));

        $colors = [
            ['#1e3a8a', '#0ea5e9'], ['#14532d', '#84cc16'], ['#9d174d', '#f97316'],
            ['#111827', '#6b7280'], ['#7f1d1d', '#ef4444'], ['#0f172a', '#7c3aed'],
            ['#78350f', '#f59e0b'], ['#365314', '#a3a3a3'],
        ];
        foreach ($films as $i => &$f) {
            $f['c1'] = $colors[$i % count($colors)][0];
            $f['c2'] = $colors[$i % count($colors)][1];
        }

        $categories = $this->categorieModel->all();

        $this->app->render('film/bibliotheque', [
            'films'      => $films,
            'categories' => $categories,
            'filters'    => $filters,
            'page'       => $page,
            'pages'      => $pages,
            'total'      => $total,
            'isManager'  => $isManager,
        ]);
    }

    public function storefront(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $films = $this->filmModel->availableForPurchase((int)$user['id'], [
            'q' => trim((string)($_GET['q'] ?? '')),
            'categorie' => $_GET['categorie'] ?? '',
        ]);
        $this->app->render('film/boutique', [
            'films' => $films,
            'categories' => $this->categorieModel->all(),
            'filters' => ['q' => $_GET['q'] ?? '', 'categorie' => $_GET['categorie'] ?? ''],
        ]);
    }

    public function purchase(int|string $id): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        try {
            $result = $this->filmModel->purchase((int)$id, (int)$user['id'], (string)$user['email']);
        } catch (\Throwable $e) {
            $this->logError($e);
            FlashHelper::set('error', 'L’achat n’a pas pu être enregistré. Réessaie.');
            $this->app->redirect('/boutique');
            return;
        }

        if ($result === 'ok') {
            FlashHelper::set('success', 'Film acheté. Il est maintenant disponible dans ta bibliothèque.');
            $this->app->redirect('/film/' . (int)$id);
        } else {
            FlashHelper::set('error', $result === 'already_owned' ? 'Tu possèdes déjà ce film.' : 'Ce film n’est plus disponible à l’achat.');
            $this->app->redirect('/boutique');
        }
    }

    public function create(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;
        if (!$this->canManage($user)) {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
            return;
        }

        $categories = $this->categorieModel->all();
        $this->app->render('film/form', [
            'mode'       => 'ajout',
            'film'       => null,
            'categories' => $categories,
        ]);
    }

    public function store(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;
        if (!$this->canManage($user)) {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
            return;
        }

        $data = $this->validateFilm($_POST);
        if ($data['errors']) {
            FlashHelper::set('error', implode(' ', $data['errors']));
            $this->app->redirect('/film/ajouter');
            return;
        }

        $upload = $this->uploadFilmImage(null);
        if ($upload['error'] !== null) {
            FlashHelper::set('error', $upload['error']);
            $this->app->redirect('/film/ajouter');
            return;
        }

        try {
            $id = $this->filmModel->create([
                'titre'          => $data['titre'],
                'description'    => $data['description'],
                'image'          => $upload['path'],
                'annee'          => $data['annee'],
                'type'           => $data['type'],
                'statut'         => $data['statut'],
                'note'           => $data['note'],
                'prix'           => $data['prix'],
                'id_utilisateur' => $user['id'],
                'id_categorie'   => $data['id_categorie'],
            ]);
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->removeUploadedImage($upload['path']);
            FlashHelper::set('error', 'Impossible d’ajouter ce film. Vérifie les données puis réessaie.');
            $this->app->redirect('/film/ajouter');
            return;
        }

        FlashHelper::set('success', 'Film ajouté avec succès.');
        $this->app->redirect('/film/' . $id);
    }

    public function show(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->canManage($user)
            ? $this->filmModel->findByIdForUser($id, (int)$user['id'])
            : $this->filmModel->findPurchasedById($id, (int)$user['id']);
        if ($film === null) {
            $this->app->halt(404, $this->app->view()->fetch('erreur/404'));
            return;
        }

        $colors = ['#1e3a8a', '#0ea5e9'];
        $film['c1'] = $colors[0];
        $film['c2'] = $colors[1];

        $this->app->render('film/detail', [
            'film' => $film,
            'canManage' => $this->canManage($user),
        ]);
    }

    public function edit(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;
        if (!$this->canManage($user)) {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
            return;
        }

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404, $this->app->view()->fetch('erreur/404'));
            return;
        }

        $categories = $this->categorieModel->all();
        $this->app->render('film/form', [
            'mode'       => 'modification',
            'film'       => $film,
            'categories' => $categories,
        ]);
    }

    public function update(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;
        if (!$this->canManage($user)) {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
            return;
        }

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404, $this->app->view()->fetch('erreur/404'));
            return;
        }

        $data = $this->validateFilm($_POST);
        if ($data['errors']) {
            FlashHelper::set('error', implode(' ', $data['errors']));
            $this->app->redirect('/film/' . $id . '/modifier');
            return;
        }

        $upload = $this->uploadFilmImage($film['image'] ?? null);
        if ($upload['error'] !== null) {
            FlashHelper::set('error', $upload['error']);
            $this->app->redirect('/film/' . $id . '/modifier');
            return;
        }

        try {
            $updated = $this->filmModel->update($id, $user['id'], [
                'titre'        => $data['titre'],
                'description'  => $data['description'],
                'image'        => $upload['path'],
                'annee'        => $data['annee'],
                'type'         => $data['type'],
                'statut'       => $data['statut'],
                'note'         => $data['note'],
                'prix'         => $data['prix'],
                'id_categorie' => $data['id_categorie'],
            ]);
        } catch (\Throwable $e) {
            $this->logError($e);
            if ($upload['path'] !== ($film['image'] ?? null)) {
                $this->removeUploadedImage($upload['path']);
            }
            FlashHelper::set('error', 'Impossible de modifier ce film. Vérifie les données puis réessaie.');
            $this->app->redirect('/film/' . $id . '/modifier');
            return;
        }

        if ($updated && ($film['image'] ?? null) !== $upload['path']) {
            $this->removeUploadedImage($film['image'] ?? null);
        }

        FlashHelper::set('success', 'Film modifié avec succès.');
        $this->app->redirect('/film/' . $id);
    }

    public function delete(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;
        if (!$this->canManage($user)) {
            $this->app->halt(403, $this->app->view()->fetch('erreur/403'));
            return;
        }

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404, $this->app->view()->fetch('erreur/404'));
            return;
        }

        $this->filmModel->softDelete($id, $user['id']);
        FlashHelper::set('success', 'Film déplacé dans la corbeille.');
        $this->app->redirect('/bibliotheque');
    }

    private function validateFilm(array $post): array
    {
        $errors = [];
        $titre = trim(is_scalar($post['titre'] ?? null) ? (string)$post['titre'] : '');
        $description = trim(is_scalar($post['description'] ?? null) ? (string)$post['description'] : '');
        $rawYear = is_scalar($post['annee'] ?? null) ? trim((string)$post['annee']) : '';
        $yearValue = $rawYear === '' ? null : filter_var($rawYear, FILTER_VALIDATE_INT);
        $annee = $yearValue === false ? null : $yearValue;
        $type = is_scalar($post['type'] ?? null) ? (string)$post['type'] : '';
        $statut = is_scalar($post['statut'] ?? null) ? (string)$post['statut'] : '';
        $rawNote = is_scalar($post['note'] ?? null) ? trim((string)$post['note']) : '';
        $note = $rawNote !== '' && is_numeric($rawNote) ? (float)$rawNote : null;
        $rawPrice = is_scalar($post['prix'] ?? null) ? trim((string)$post['prix']) : '';
        $price = $rawPrice !== '' && ctype_digit($rawPrice) ? (int)$rawPrice : null;
        $rawCategory = is_scalar($post['categorie'] ?? null) ? trim((string)$post['categorie']) : '';
        $idCategorie = $rawCategory !== '' && ctype_digit($rawCategory) ? (int)$rawCategory : null;

        if ($titre === '') $errors[] = 'Le titre est obligatoire.';
        if (mb_strlen($titre) > 200) $errors[] = 'Le titre ne peut pas dépasser 200 caractères.';
        if ($rawYear !== '' && $yearValue === false) $errors[] = 'Année invalide.';
        if ($rawNote !== '' && !is_numeric($rawNote)) $errors[] = 'La note doit être un nombre.';
        if ($price === null) $errors[] = 'Le prix en Ariary est obligatoire et doit être un nombre entier positif.';
        if ($rawCategory !== '' && (!ctype_digit($rawCategory) || (int)$rawCategory < 1)) $errors[] = 'Catégorie invalide.';
        if (!in_array($type, ['FILM', 'SERIE'], true)) $errors[] = 'Type invalide.';
        if (!in_array($statut, ['A_REGARDER', 'EN_COURS', 'TERMINE'], true)) $errors[] = 'Statut invalide.';
        if ($annee !== null && ($annee < 1888 || $annee > 2100)) $errors[] = 'L\'année doit être comprise entre 1888 et 2100.';
        if ($note !== null && ($note < 0 || $note > 10)) $errors[] = 'La note doit être comprise entre 0 et 10.';
        if ($idCategorie !== null && !$this->categorieModel->exists($idCategorie)) $errors[] = 'La catégorie sélectionnée n’existe plus.';

        // If categorie is provided as name (from old form), try to resolve
        if ($idCategorie === null && !empty($post['categorie_nom'])) {
            // ignore
        }

        return [
            'errors'       => $errors,
            'titre'        => $titre,
            'description'  => $description,
            'annee'        => $annee,
            'type'         => $type,
            'statut'       => $statut,
            'note'         => $note,
            'prix'         => $price,
            'id_categorie' => $idCategorie,
        ];
    }

    private function canManage(array $user): bool
    {
        return in_array($user['role'] ?? '', ['GESTIONNAIRE', 'ADMIN'], true);
    }

    /** Validate and store a poster in a non-executable, public image directory. */
    private function uploadFilmImage(?string $currentPath): array
    {
        $file = $_FILES['image'] ?? null;
        if (!$file || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['path' => $currentPath, 'error' => null];
        }
        if ((int)($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['path' => $currentPath, 'error' => 'Le téléversement de l’image a échoué.'];
        }
        if (!isset($file['tmp_name'], $file['size']) || (int)$file['size'] > 5 * 1024 * 1024) {
            return ['path' => $currentPath, 'error' => 'L’image ne doit pas dépasser 5 Mo.'];
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($extensions[$mime]) || @getimagesize($file['tmp_name']) === false) {
            return ['path' => $currentPath, 'error' => 'Choisis une image JPG, PNG ou WebP valide.'];
        }

        $directory = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'films';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            return ['path' => $currentPath, 'error' => 'Le dossier des affiches est indisponible.'];
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($file['tmp_name'], $directory . DIRECTORY_SEPARATOR . $filename)) {
            return ['path' => $currentPath, 'error' => 'Impossible d’enregistrer cette image.'];
        }

        return ['path' => '/assets/images/films/' . $filename, 'error' => null];
    }

    private function removeUploadedImage(?string $path): void
    {
        if (!$path || !preg_match('~^/assets/images/films/[a-f0-9]{32}\.(jpg|png|webp)$~', $path)) {
            return;
        }
        $file = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'public' . str_replace('/', DIRECTORY_SEPARATOR, $path);
        if (is_file($file)) {
            @unlink($file);
        }
    }
}
