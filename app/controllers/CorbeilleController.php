<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\models\FilmModel;
use flight\Engine;

class CorbeilleController
{
    protected Engine $app;
    protected FilmModel $filmModel;

    public function __construct(Engine $app, FilmModel $filmModel)
    {
        $this->app = $app;
        $this->filmModel = $filmModel;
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

        $supprimes = $this->filmModel->deletedByUser($user['id']);
        $colors = [['#365314','#a3a3a3'],['#7c2d12','#fb923c'],['#3b0764','#dc2626'],['#1e3a8a','#0ea5e9']];
        foreach ($supprimes as $i => &$f) {
            $f['c1'] = $colors[$i % count($colors)][0];
            $f['c2'] = $colors[$i % count($colors)][1];
        }

        $this->app->render('corbeille/index', [
            'supprimes' => $supprimes,
        ]);
    }

    public function restore(int $id): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findDeletedByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $this->filmModel->restore($id, $user['id']);
        FlashHelper::set('success', 'Film restauré.');
        $this->app->redirect('/corbeille');
    }

    public function forceDelete(int $id): void
    {
        $user = $this->ensureAuth();
        if (!$user) return;

        $film = $this->filmModel->findDeletedByIdForUser($id, $user['id']);
        if ($film === null) {
            $this->app->halt(404);
            return;
        }

        $this->filmModel->forceDelete($id, $user['id']);
        FlashHelper::set('success', 'Film supprimé définitivement.');
        $this->app->redirect('/corbeille');
    }
}
