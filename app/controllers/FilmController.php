<<<<<<< HEAD
<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\helpers\ValidationHelper;
use app\models\CategorieModel;
use app\models\FilmModel;
use flight\Engine;

class FilmController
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

        $films = $this->filmModel->findAllByUser($user['id'], $filters, $limit, $offset);
        $total = $this->filmModel->countByUser($user['id'], $filters);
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
        ]);
    }

    public function create(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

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

        $data = $this->validateFilm($_POST);
        if ($data['errors']) {
            FlashHelper::set('error', implode(' ', $data['errors']));
            $this->app->redirect('/film/ajouter');
            return;
        }

        $id = $this->filmModel->create([
            'titre'         => $data['titre'],
            'description'   => $data['description'],
            'image'         => null,
            'annee'         => $data['annee'],
            'type'          => $data['type'],
            'statut'        => $data['statut'],
            'note'          => $data['note'],
            'id_utilisateur' => $user['id'],
            'id_categorie'  => $data['id_categorie'],
        ]);

        FlashHelper::set('success', 'Film ajouté avec succès.');
        $this->app->redirect('/film/' . $id);
    }

    public function show(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $colors = ['#1e3a8a', '#0ea5e9'];
        $film['c1'] = $colors[0];
        $film['c2'] = $colors[1];

        $this->app->render('film/detail', [
            'film' => $film,
        ]);
    }

    public function edit(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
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

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $data = $this->validateFilm($_POST);
        if ($data['errors']) {
            FlashHelper::set('error', implode(' ', $data['errors']));
            $this->app->redirect('/film/' . $id . '/modifier');
            return;
        }

        $this->filmModel->update($id, $user['id'], [
            'titre'        => $data['titre'],
            'description'  => $data['description'],
            'image'        => $film['image'],
            'annee'        => $data['annee'],
            'type'         => $data['type'],
            'statut'       => $data['statut'],
            'note'         => $data['note'],
            'id_categorie' => $data['id_categorie'],
        ]);

        FlashHelper::set('success', 'Film modifié avec succès.');
        $this->app->redirect('/film/' . $id);
    }

    public function delete(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $this->filmModel->softDelete($id, $user['id']);
        FlashHelper::set('success', 'Film déplacé dans la corbeille.');
        $this->app->redirect('/bibliotheque');
    }

    private function validateFilm(array $post): array
    {
        $errors = [];
        $titre = trim($post['titre'] ?? '');
        $description = trim($post['description'] ?? '');
        $annee = $post['annee'] !== '' ? (int)$post['annee'] : null;
        $type = $post['type'] ?? 'FILM';
        $statut = $post['statut'] ?? 'A_REGARDER';
        $note = $post['note'] !== '' && $post['note'] !== null ? (float)$post['note'] : null;
        $idCategorie = !empty($post['categorie']) ? (int)$post['categorie'] : null;

        if ($titre === '') $errors[] = 'Le titre est obligatoire.';
        if (!in_array($type, ['FILM', 'SERIE'], true)) $errors[] = 'Type invalide.';
        if (!in_array($statut, ['A_REGARDER', 'EN_COURS', 'TERMINE'], true)) $errors[] = 'Statut invalide.';
        if ($annee !== null && ($annee < 1888 || $annee > 2100)) $errors[] = 'L\'année doit être comprise entre 1888 et 2100.';
        if ($note !== null && ($note < 0 || $note > 10)) $errors[] = 'La note doit être comprise entre 0 et 10.';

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
            'id_categorie' => $idCategorie,
        ];
    }
}
=======
<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\helpers\ValidationHelper;
use app\models\CategorieModel;
use app\models\FilmModel;
use flight\Engine;

class FilmController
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

        $films = $this->filmModel->findAllByUser($user['id'], $filters, $limit, $offset);
        $total = $this->filmModel->countByUser($user['id'], $filters);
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
        ]);
    }

    public function create(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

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

        $data = $this->validateFilm($_POST);
        if ($data['errors']) {
            FlashHelper::set('error', implode(' ', $data['errors']));
            $this->app->redirect('/film/ajouter');
            return;
        }

        $id = $this->filmModel->create([
            'titre'         => $data['titre'],
            'description'   => $data['description'],
            'image'         => null,
            'annee'         => $data['annee'],
            'type'          => $data['type'],
            'statut'        => $data['statut'],
            'note'          => $data['note'],
            'id_utilisateur' => $user['id'],
            'id_categorie'  => $data['id_categorie'],
        ]);

        FlashHelper::set('success', 'Film ajouté avec succès.');
        $this->app->redirect('/film/' . $id);
    }

    public function show(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $colors = ['#1e3a8a', '#0ea5e9'];
        $film['c1'] = $colors[0];
        $film['c2'] = $colors[1];

        $this->app->render('film/detail', [
            'film' => $film,
        ]);
    }

    public function edit(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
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

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $data = $this->validateFilm($_POST);
        if ($data['errors']) {
            FlashHelper::set('error', implode(' ', $data['errors']));
            $this->app->redirect('/film/' . $id . '/modifier');
            return;
        }

        $this->filmModel->update($id, $user['id'], [
            'titre'        => $data['titre'],
            'description'  => $data['description'],
            'image'        => $film['image'],
            'annee'        => $data['annee'],
            'type'         => $data['type'],
            'statut'       => $data['statut'],
            'note'         => $data['note'],
            'id_categorie' => $data['id_categorie'],
        ]);

        FlashHelper::set('success', 'Film modifié avec succès.');
        $this->app->redirect('/film/' . $id);
    }

    public function delete(int|string $id): void
    {
        $id = (int)$id;
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $this->filmModel->softDelete($id, $user['id']);
        FlashHelper::set('success', 'Film déplacé dans la corbeille.');
        $this->app->redirect('/bibliotheque');
    }

    private function validateFilm(array $post): array
    {
        $errors = [];
        $titre = trim($post['titre'] ?? '');
        $description = trim($post['description'] ?? '');
        $annee = $post['annee'] !== '' ? (int)$post['annee'] : null;
        $type = $post['type'] ?? 'FILM';
        $statut = $post['statut'] ?? 'A_REGARDER';
        $note = $post['note'] !== '' && $post['note'] !== null ? (float)$post['note'] : null;
        $idCategorie = !empty($post['categorie']) ? (int)$post['categorie'] : null;

        if ($titre === '') $errors[] = 'Le titre est obligatoire.';
        if (!in_array($type, ['FILM', 'SERIE'], true)) $errors[] = 'Type invalide.';
        if (!in_array($statut, ['A_REGARDER', 'EN_COURS', 'TERMINE'], true)) $errors[] = 'Statut invalide.';
        if ($annee !== null && ($annee < 1888 || $annee > 2100)) $errors[] = 'L\'année doit être comprise entre 1888 et 2100.';
        if ($note !== null && ($note < 0 || $note > 10)) $errors[] = 'La note doit être comprise entre 0 et 10.';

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
            'id_categorie' => $idCategorie,
        ], $errors];
    }

    private function handleImage(?string $current): array
    {
        $file = $_FILES['image'] ?? null;

        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return [$current, null];
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [$current, "Erreur lors de l'envoi de l'image."];
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            return [$current, "L'image ne doit pas dépasser 2 Mo."];
        }

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext) {
            return [$current, 'Formats acceptés : JPG, PNG, WEBP.'];
        }

        $dir = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . self::UPLOAD_URL;
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
            return [$current, "Impossible d'enregistrer l'image."];
        }

        return [self::UPLOAD_URL . $name, null];
    }
}
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
