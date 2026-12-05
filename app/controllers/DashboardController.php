<?php

namespace app\controllers;

use Flight;
use app\models\FilmModel;

use app\helpers\FilmViewHelper;

class DashboardController extends BaseController
{
    // GET /dashboard
    public function index(): void
    {
        $model = new FilmModel(Flight::db());
        $uid = $this->userId();

        try {
            $stats         = $model->getStats($uid);
            $derniers      = $model->getLatest($uid, 6);
            $parCategorie  = $model->getCountByCategorie($uid);
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger le tableau de bord.');
            $stats = ['total' => 0, 'films' => 0, 'series' => 0, 'a_regarder' => 0, 'en_cours' => 0, 'termine' => 0];
            $derniers = $parCategorie = [];
        }

        Flight::render('film/dashboard', [
            'stats'    => $stats,
            'derniers' => FilmViewHelper::decorateAll($derniers),
        ]);
    }
}