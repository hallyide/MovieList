<?php

declare(strict_types=1);

namespace app\middlewares;

use app\helpers\RoleHelper;
use flight\Engine;

class AuthMiddleware
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (RoleHelper::current() === 'VISITEUR') {
            $this->app->redirect('/login');
            return;
        }
    }
}
