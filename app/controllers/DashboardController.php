<?php

declare(strict_types=1);

namespace app\controllers;

use app\helpers\FlashHelper;
use app\helpers\SessionHelper;
use app\models\FilmModel;
use flight\Engine;

class DashboardController
{
    protected Engine $app;
    protected FilmModel $filmModel;

    public function __construct(Engine $app, FilmModel $filmModel)
    {
        $this->app = $app;
        $this->filmModel = $filmModel;
    }

    public function index(): void
    {
        SessionHelper::init();
        $user = SessionHelper::getUser();
        if (!$user) {
            $this->app->redirect('/login');
            return;
        }

        $isManager = in_array($user['role'] ?? '', ['GESTIONNAIRE', 'ADMIN'], true);
        $stats = $isManager
            ? $this->filmModel->statsForUser((int)$user['id'])
            : $this->filmModel->purchasedStatsForUser((int)$user['id']);
        $derniers = $isManager
            ? $this->filmModel->latestByUser((int)$user['id'], 5)
            : $this->filmModel->latestPurchasedByUser((int)$user['id'], 5);

        // add colors for cards
        $colors = [
            ['#1e3a8a', '#0ea5e9'], ['#14532d', '#84cc16'], ['#9d174d', '#f97316'],
            ['#111827', '#6b7280'], ['#7f1d1d', '#ef4444'], ['#0f172a', '#7c3aed'],
        ];
        foreach ($derniers as $i => &$d) {
            $d['c1'] = $colors[$i % count($colors)][0];
            $d['c2'] = $colors[$i % count($colors)][1];
        }

        $this->app->render('film/dashboard', [
            'stats_data' => $stats,
            'derniers'   => $derniers,
            'user_nom'   => $user['prenom'],
            'isManager'  => $isManager,
        ]);
    }
}
