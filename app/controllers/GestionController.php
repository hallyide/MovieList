<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\JournalModel;
use app\models\StatistiqueModel;
use app\models\UtilisateurModel;
use Flight;

final class GestionController extends BaseController
{
    private StatistiqueModel $statistiquesModel;
    private UtilisateurModel $utilisateurModel;
    private JournalModel $journalModel;

    public function __construct(
        StatistiqueModel $statistiquesModel,
        UtilisateurModel $utilisateurModel,
        JournalModel $journalModel
    ) {
        $this->statistiquesModel = $statistiquesModel;
        $this->utilisateurModel = $utilisateurModel;
        $this->journalModel = $journalModel;
    }

    public function statistiques(): void
    {
        try {
            Flight::render('gestion/statistiques', [
                'stats' => $this->statistiquesModel->globales(),
                'top' => $this->statistiquesModel->topCategories(5),
            ]);
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger les statistiques.');
            Flight::render('gestion/statistiques', [
                'stats' => ['utilisateurs_actifs' => 0, 'total_films' => 0, 'total_series' => 0, 'suggestions_attente' => 0],
                'top' => [],
            ]);
        }
    }

    public function utilisateurs(): void
    {
        try {
            $users = $this->utilisateurModel->gestionList();
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger la liste des utilisateurs.');
            $users = [];
        }
        Flight::render('gestion/utilisateurs', ['utilisateurs' => $users]);
    }

    public function journal(): void
    {
        $page = max(1, (int) (Flight::request()->query['page'] ?? 1));
        $perPage = 25;
        try {
            $total = $this->journalModel->count();
            $entries = $this->journalModel->getPage(($page - 1) * $perPage, $perPage);
        } catch (\Throwable $e) {
            $this->logError($e);
            $this->flash('error', 'Impossible de charger le journal.');
            $entries = [];
            $total = 0;
        }
        Flight::render('gestion/journal', [
            'entries' => $entries,
            'page' => $page,
            'pages' => max(1, (int) ceil($total / $perPage)),
            'total' => $total,
        ]);
    }
}
