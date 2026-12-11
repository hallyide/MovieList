<?php

declare(strict_types=1);

namespace app\middlewares;

use app\helpers\RoleHelper;
use flight\Engine;

class RoleMiddleware
{
    private Engine $app;
    private string $requiredRole;

    public function __construct(Engine $app, string $requiredRole = RoleHelper::GESTIONNAIRE)
    {
        $this->app = $app;
        $this->requiredRole = $requiredRole;
    }

    public function before(array $params): void
    {
        if (RoleHelper::current() === 'VISITEUR') {
            $this->app->redirect('/login');
            return;
        }

        if (!RoleHelper::atLeast($this->requiredRole)) {
            $body = $this->app->view()->fetch('erreur/403');
            $this->app->halt(403, $body);
        }
    }
}
