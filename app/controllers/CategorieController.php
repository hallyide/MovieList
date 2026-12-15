<?php

namespace app\controllers;

use Flight;
use app\helpers\RoleHelper;
use app\models\CategorieModel;
use app\models\FilmModel;
use app\models\JournalModel;

class CategorieController extends BaseController
{
    private function model(): CategorieModel
    {
        return new CategorieModel(Flight::db());
    }

    private function journal(string $action, string $details): void
    {
        (new JournalModel(Flight::db()))->log($this->userId(), $action, $details);
    }

    private function canManageCategories(): bool
    {
        if (RoleHelper::atLeast(RoleHelper::GESTIONNAIRE)) {
            return true;
        }

        Flight::response()->status(403);
        Flight::render('erreur/403');
        return false;
    }

    // GET /decouvrir (public, lecture seule)
    public function publicList(): void
    {
        try {
            $categories = $this->model()->getNamesOnly();
        } catch (\Throwable $e) {
            $this->logError($e);
            $categories = [];
        }
        Flight::render('decouvrir', ['categories' => $categories]);
    }

    // GET /categories
    public function index(): void
    {
        $uid = $this->userId();
        $selected = null;
        $filmsCategorie = [];

        try {
            $categories = $this->model()->getAllWithCount($uid);

            $rawVoir = Flight::request()->query['voir'] ?? 0;
            $voir = is_scalar($rawVoir) ? max(0, (int)$rawVoir) : 0;
            if ($voir > 0 && ($selected = $this->model()->findById($voir))) {
                $filmsCategorie = (new FilmModel(Flight::db()))->getByCategorie($voir, $uid);
            }
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger les catégories.');
            $categories = [];
        }

        Flight::render('categorie/index', [
            'categories'     => $categories,
            'selected'       => $selected,
            'filmsCategorie' => $filmsCategorie,
        ]);
    }

    // POST /categories/ajouter  (GESTIONNAIRE + ADMIN)
    public function store(): void
    {
        if (!$this->canManageCategories()) {
            return;
        }

        $nom = trim(is_scalar($_POST['nom'] ?? null) ? (string)$_POST['nom'] : '');

        if ($error = $this->validateNom($nom, null)) {
            $this->flash('error', $error);
            $this->redirect('/categories');
            return;
        }

        try {
            $id = $this->model()->create($nom);
            $this->journal('CATEGORIE_CREEE', "#$id : $nom");
            $this->flash('success', "La catégorie « $nom » a été ajoutée.");
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', "Impossible d'ajouter la catégorie.");
        }
        $this->redirect('/categories');
    }

    // POST /categories/@id/modifier
    public function update(int|string $id): void
    {
        $id = (int)$id;
        if (!$this->canManageCategories()) {
            return;
        }

        $ancienne = $this->model()->findById($id);
        if (!$ancienne) {
            $this->notFound();
            return;
        }

        $nom = trim(is_scalar($_POST['nom'] ?? null) ? (string)$_POST['nom'] : '');
        if ($error = $this->validateNom($nom, $id)) {
            $this->flash('error', $error);
            $this->redirect('/categories');
            return;
        }

        try {
            $this->model()->update($id, $nom);
            $this->journal('CATEGORIE_MODIFIEE', "#$id : {$ancienne['nom']} → $nom");
            $this->flash('success', 'Catégorie modifiée avec succès.');
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de modifier la catégorie.');
        }
        $this->redirect('/categories');
    }

    // POST /categories/@id/supprimer
    public function delete(int|string $id): void
    {
        $id = (int)$id;
        if (!$this->canManageCategories()) {
            return;
        }

        $cat = $this->model()->findById($id);
        if (!$cat) {
            $this->notFound();
            return;
        }

        try {
            $this->model()->delete($id);
            $this->journal('CATEGORIE_SUPPRIMEE', "#$id : {$cat['nom']}");
            $this->flash('success', 'Catégorie supprimée. Les films associés sont conservés sans catégorie.');
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de supprimer la catégorie.');
        }
        $this->redirect('/categories');
    }

    private function validateNom(string $nom, ?int $excludeId): ?string
    {
        if ($nom === '' || mb_strlen($nom) > 100) {
            return 'Le nom de la catégorie est obligatoire (100 caractères maximum).';
        }
        if ($this->model()->nameExists($nom, $excludeId)) {
            return 'Une catégorie portant ce nom existe déjà.';
        }
        return null;
    }
}
