<?php

namespace app\controllers;

use Flight;
use app\models\CategorieModel;

use app\models\FilmModel;
class CategorieController extends BaseController
{
    private function model(): CategorieModel
    {
        return new CategorieModel(Flight::db());
    }

    // GET /categories
    public function index(): void
    {
        $uid = $this->userId();
        $selected = null;
        $filmsCategorie = [];

        try {
            $categories = $this->model()->getAllWithCount($uid);

            $voir = (int) (Flight::request()->query['voir'] ?? 0);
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

    // POST /categories/ajouter
    public function store(): void
    {
        $nom = trim((string) ($_POST['nom'] ?? ''));

        if ($error = $this->validateNom($nom, null)) {
            $this->flash('error', $error);
            $this->redirect('/categories');
            return;
        }

        try {
            $this->model()->create($nom);
            $this->flash('success', 'Catégorie ajoutée avec succès.');
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', "Impossible d'ajouter la catégorie.");
        }
        $this->redirect('/categories');
    }

    // POST /categories/@id/modifier
    public function update(int $id): void
    {
        if (!$this->model()->exists($id)) {
            $this->notFound();
            return;
        }

        $nom = trim((string) ($_POST['nom'] ?? ''));
        if ($error = $this->validateNom($nom, $id)) {
            $this->flash('error', $error);
            $this->redirect('/categories');
            return;
        }

        try {
            $this->model()->update($id, $nom);
            $this->flash('success', 'Catégorie modifiée avec succès.');
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de modifier la catégorie.');
        }
        $this->redirect('/categories');
    }

    // POST /categories/@id/supprimer
    public function delete(int $id): void
    {
        if (!$this->model()->exists($id)) {
            $this->notFound();
            return;
        }

        try {
            $this->model()->delete($id);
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
            return 'Cette catégorie existe déjà.';
        }
        return null;
    }
}