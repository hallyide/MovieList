<?php

namespace app\controllers;

use Flight;
use app\models\FilmModel;
use app\models\CategorieModel;

use app\helpers\FilmViewHelper;

class FilmController extends BaseController
{
    private const PER_PAGE = 12;
    private const UPLOAD_URL = '/assets/images/films/';   // remplace UPLOAD_DIR


    private function films(): FilmModel
    {
        return new FilmModel(Flight::db());
    }

    private function categories(): CategorieModel
    {
        return new CategorieModel(Flight::db());
    }

    // ------------------------------------------------------------
    // GET /bibliotheque
    // ------------------------------------------------------------
    public function index(): void
    {
        $q = Flight::request()->query;

        // tri = "titre_asc" | "titre_desc" | "annee_asc" | "annee_desc" | "date_asc" | "date_desc"
        $tri = (string) ($q['tri'] ?? 'date_desc');
        if (!preg_match('/^(titre|annee|date)_(asc|desc)$/', $tri)) {
            $tri = 'date_desc';
        }
        [$col, $dir] = explode('_', $tri);

        $filters = [
            'q'         => trim((string) ($q['q'] ?? '')),
            'type'      => (string) ($q['type'] ?? ''),
            'statut'    => (string) ($q['statut'] ?? ''),
            'categorie' => (int) ($q['categorie'] ?? 0),
            'tri'       => $tri,          // valeur affichée dans la vue
        ];
        $page = (int) ($q['page'] ?? 1);

        try {
            $result = $this->films()->getBibliotheque(
                $this->userId(),
                $filters + ['ordre' => $dir] + ['tri' => $col], // le tri du modèle = colonne seule
                $page,
                self::PER_PAGE
            );
            $categories = $this->categories()->getAll();
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger la bibliothèque.');
            $result = ['items' => [], 'pagination' => ['page' => 1, 'pages' => 1, 'total' => 0, 'perPage' => self::PER_PAGE]];
            $categories = [];
        }

        Flight::render('film/bibliotheque', [
            'films'      => FilmViewHelper::decorateAll($result['items']),
            'pagination' => $result['pagination'],
            'filters'    => $filters,
            'categories' => $categories,
        ]);
    }

    // ------------------------------------------------------------
    // GET /film/@id
    // ------------------------------------------------------------
    public function show(int $id): void
    {
        $film = $this->films()->findForUser($id, $this->userId());
        if (!$film) {
            $this->notFound();
            return;
        }
        Flight::render('film/detail', ['film' => FilmViewHelper::decorate($film)]);
    }

    // ------------------------------------------------------------
    // GET /film/ajouter
    // ------------------------------------------------------------
    public function create(): void
    {
        Flight::render('film/form', [
            'film'       => null,
            'categories' => $this->categories()->getAll(),
            'old'        => [],
            'errors'     => [],
        ]);
    }

    // ------------------------------------------------------------
    // POST /film/ajouter
    // ------------------------------------------------------------
    public function store(): void
    {
        [$data, $errors] = $this->validate(null);

        if ($errors) {
            Flight::response()->status(422);
            Flight::render('film/form', [
                'film'       => null,
                'categories' => $this->categories()->getAll(),
                'old'        => $_POST,
                'errors'     => $errors,
            ]);
            return;
        }

        try {
            $this->films()->create($this->userId(), $data);
            $this->flash('success', 'Film ajouté avec succès.');
            $this->redirect('/bibliotheque');
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', "Impossible d'enregistrer le film.");
            $this->redirect('/film/ajouter');
        }
    }

    // ------------------------------------------------------------
    // GET /film/@id/modifier
    // ------------------------------------------------------------
    public function edit(int $id): void
    {
        $film = $this->films()->findForUser($id, $this->userId());
        if (!$film) {
            $this->notFound();
            return;
        }
        Flight::render('film/form', [
            'film'       => $film,
            'categories' => $this->categories()->getAll(),
            'old'        => [],
            'errors'     => [],
        ]);
    }

    // ------------------------------------------------------------
    // POST /film/@id/modifier
    // ------------------------------------------------------------
    public function update(int $id): void
    {
        $film = $this->films()->findForUser($id, $this->userId());
        if (!$film) {
            $this->notFound();
            return;
        }

        [$data, $errors] = $this->validate($film);

        if ($errors) {
            Flight::response()->status(422);
            Flight::render('film/form', [
                'film'       => $film,
                'categories' => $this->categories()->getAll(),
                'old'        => $_POST,
                'errors'     => $errors,
            ]);
            return;
        }

        try {
            $this->films()->update($id, $this->userId(), $data);
            $this->flash('success', 'Film modifié avec succès.');
            $this->redirect('/film/' . $id);
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de modifier le film.');
            $this->redirect('/film/' . $id . '/modifier');
        }
    }

    // ------------------------------------------------------------
    // POST /film/@id/supprimer  (suppression logique)
    // ------------------------------------------------------------
    public function delete(int $id): void
    {
        try {
            $ok = $this->films()->softDelete($id, $this->userId());
        } catch (\Throwable $e) {
            $this->logError($e);
            $ok = false;
        }

        $ok
            ? $this->flash('success', 'Film déplacé dans la corbeille.')
            : $this->flash('error', "Vous n'avez pas accès à cette ressource.");

        $this->redirect('/bibliotheque');
    }

    // ============================================================
    // VALIDATION
    // ============================================================
    /** @return array{0: array, 1: array} [données propres, erreurs] */
    private function validate(?array $existing): array
    {
        $errors = [];

        $titre = trim((string) ($_POST['titre'] ?? ''));
        if ($titre === '' || mb_strlen($titre) > 200) {
            $errors['titre'] = 'Le titre est obligatoire (200 caractères maximum).';
        }

        $description = trim((string) ($_POST['description'] ?? ''));
        if (mb_strlen($description) > 5000) {
            $errors['description'] = 'La description est trop longue.';
        }

        $type = (string) ($_POST['type'] ?? '');
        if (!in_array($type, FilmModel::TYPES, true)) {
            $errors['type'] = 'Type invalide.';
        }

        $statut = (string) ($_POST['statut'] ?? '');
        if (!in_array($statut, FilmModel::STATUTS, true)) {
            $errors['statut'] = 'Statut invalide.';
        }

        // Année (facultative)
        $annee = null;
        $rawAnnee = trim((string) ($_POST['annee'] ?? ''));
        if ($rawAnnee !== '') {
            $annee = filter_var($rawAnnee, FILTER_VALIDATE_INT);
            if ($annee === false || $annee < 1888 || $annee > 2100) {
                $errors['annee'] = "L'année doit être comprise entre 1888 et 2100.";
                $annee = null;
            }
        }

        // Note (facultative) : 0 à 10
        $note = null;
        $rawNote = str_replace(',', '.', trim((string) ($_POST['note'] ?? '')));
        if ($rawNote !== '') {
            if (!is_numeric($rawNote) || (float) $rawNote < 0 || (float) $rawNote > 10) {
                $errors['note'] = 'La note doit être comprise entre 0 et 10.';
            } else {
                $note = round((float) $rawNote, 1);
            }
        }

        // Catégorie (facultative, mais doit exister)
        $idCategorie = null;
        $rawCat = (string) ($_POST['id_categorie'] ?? '');
        if ($rawCat !== '') {
            $idCategorie = (int) $rawCat;
            if (!$this->categories()->exists($idCategorie)) {
                $errors['id_categorie'] = "Cette catégorie n'existe pas.";
                $idCategorie = null;
            }
        }

        // Image (facultative)
        [$image, $imgError] = $this->handleImage($existing['image'] ?? null);
        if ($imgError) {
            $errors['image'] = $imgError;
        }

        return [[
            'titre'        => $titre,
            'description'  => $description !== '' ? $description : null,
            'image'        => $image,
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