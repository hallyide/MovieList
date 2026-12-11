<?php

namespace app\controllers;

use Flight;
use app\models\StatistiqueModel;

class StatistiqueController extends BaseController
{
    // GET /gestion/statistiques
    public function index(): void
    {
        $model = new StatistiqueModel(Flight::db());

        try {
            $stats = $model->globales();
            $top   = $model->topCategories(5);
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger les statistiques.');
            $stats = ['utilisateurs_actifs' => 0, 'total_films' => 0, 'total_series' => 0, 'suggestions_attente' => 0];
            $top = [];
        }

        Flight::render('gestion/statistiques', ['stats' => $stats, 'top' => $top]);
    }
}