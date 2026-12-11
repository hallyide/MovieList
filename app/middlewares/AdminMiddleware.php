<?php

declare(strict_types=1);

namespace app\middlewares;

use app\helpers\SessionHelper;
use flight\Engine;

class AdminMiddleware
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        SessionHelper::init();

        if (!SessionHelper::isConnected()) {
            $this->app->redirect('/login');
        }

        if (SessionHelper::getRole() !== 'ADMIN') {
            $this->app->halt(403, 'Accès réservé aux administrateurs.');
        }
    }
}
