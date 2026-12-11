<?php

declare(strict_types=1);

namespace app\middlewares;

use app\helpers\RoleHelper;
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
        $role = RoleHelper::current();
        if ($role === 'VISITEUR') {
            $this->app->redirect('/login');
            return;
        }

        if ($role !== RoleHelper::ADMIN) {
            $body = $this->app->view()->fetch('erreur/403');
            $this->app->halt(403, $body);
        }
    }
}
