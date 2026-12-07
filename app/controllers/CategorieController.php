<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\models\CategorieModel;
use flight\Engine;

class CategorieController
{
    protected Engine $app;
    protected CategorieModel $categorieModel;

    public function __construct(Engine $app, CategorieModel $categorieModel)
    {
        $this->app = $app;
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

        $categories = $this->categorieModel->all();
        $voir = isset($_GET['voir']) ? (int)$_GET['voir'] : null;
        $filmsCategorie = [];
        $selected = null;

        if ($voir) {
            $selected = $this->categorieModel->findById($voir);
            if ($selected) {
                $filmsCategorie = $this->categorieModel->filmsByCategorie($voir, $user['id']);
            }
        }

        $this->app->render('categorie/index', [
            'categories'       => $categories,
            'selected'         => $selected,
            'films_categorie'  => $filmsCategorie,
        ]);
    }

    public function store(): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $nom = trim($_POST['nom'] ?? '');
        if ($nom === '') {
            FlashHelper::set('error', 'Le nom de la catégorie est obligatoire.');
            $this->app->redirect('/categories');
            return;
        }

        if ($this->categorieModel->findByName($nom)) {
            FlashHelper::set('error', 'Une catégorie portant ce nom existe déjà.');
            $this->app->redirect('/categories');
            return;
        }

        $this->categorieModel->create($nom);
        FlashHelper::set('success', 'Catégorie ajoutée.');
        $this->app->redirect('/categories');
    }

    public function update(int $id): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $nom = trim($_POST['nom'] ?? '');
        if ($nom === '') {
            FlashHelper::set('error', 'Le nom de la catégorie est obligatoire.');
            $this->app->redirect('/categories');
            return;
        }

        $existing = $this->categorieModel->findByName($nom);
        if ($existing && (int)$existing['id'] !== $id) {
            FlashHelper::set('error', 'Une catégorie portant ce nom existe déjà.');
            $this->app->redirect('/categories');
            return;
        }

        $this->categorieModel->update($id, $nom);
        FlashHelper::set('success', 'Catégorie modifiée.');
        $this->app->redirect('/categories');
    }

    public function delete(int $id): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $this->categorieModel->delete($id);
        FlashHelper::set('success', 'Catégorie supprimée.');
        $this->app->redirect('/categories');
    }
}
