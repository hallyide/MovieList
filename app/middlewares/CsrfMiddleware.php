<?php

declare(strict_types=1);

namespace app\middlewares;

use app\helpers\CsrfHelper;
use app\helpers\SessionHelper;
use flight\Engine;

final class CsrfMiddleware
{
    private Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET')) !== 'POST') {
            return;
        }

        SessionHelper::init();
        if (!CsrfHelper::valid($_POST['_csrf'] ?? null)) {
            $body = $this->app->view()->fetch('erreur/403');
            $this->app->halt(403, $body);
        }
    }
}
