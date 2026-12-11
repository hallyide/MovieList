<<<<<<< HEAD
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
=======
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

        Flight::render('corbeille/index', ['films' => FilmViewHelper::decorateAll($films)]);
    }

    // POST /corbeille/@id/restaurer
    public function restore(int $id): void
    {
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
    public function forceDelete(int $id): void
    {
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
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
