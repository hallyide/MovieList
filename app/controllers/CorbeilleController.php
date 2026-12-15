<?php

namespace app\controllers;

use Flight;
use app\models\FilmModel;

use app\helpers\FilmViewHelper;

class CorbeilleController extends BaseController
{
    private function model(): FilmModel
    {
        return new FilmModel(Flight::db());
    }

    // GET /corbeille
    public function index(): void
    {
        try {
            $films = $this->model()->getDeleted($this->userId());
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger la corbeille.');
            $films = [];
        }

        Flight::render('corbeille/index', ['supprimes' => FilmViewHelper::decorateAll($films)]);
    }

    // POST /corbeille/@id/restaurer
    public function restore(int|string $id): void
    {
        $id = (int)$id;
        try {
            $ok = $this->model()->restore($id, $this->userId());
        } catch (\Throwable $e) {
            $this->logError($e);
            $ok = false;
        }

        $ok
            ? $this->flash('success', 'Film restauré.')
            : $this->flash('error', "Vous n'avez pas accès à cette ressource.");

        $this->redirect('/corbeille');
    }

    // POST /corbeille/@id/supprimer-definitivement
    public function forceDelete(int|string $id): void
    {
        $id = (int)$id;
        $model = $this->model();

        try {
            $film = $model->findDeletedForUser($id, $this->userId());
            $ok = $film && $model->forceDelete($id, $this->userId());

            // forceDelete() : remplace le bloc de nettoyage du fichier
            if ($ok && !empty($film['image']) && str_starts_with($film['image'], '/assets/images/films/')) {
                $path = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . $film['image'];
                if (is_file($path)) {
                    @unlink($path);
                }
            }

        } catch (\Throwable $e) {
            $this->logError($e);
            $ok = false;
        }

        $ok
            ? $this->flash('success', 'Film supprimé définitivement.')
            : $this->flash('error', "Vous n'avez pas accès à cette ressource.");

        $this->redirect('/corbeille');
    }
}
