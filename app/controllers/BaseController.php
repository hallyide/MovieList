<?php

namespace app\controllers;

use Flight;
use app\helpers\FlashHelper; // fourni par Marouane

abstract class BaseController
{
    /** L'id vient TOUJOURS de la session, jamais d'un formulaire. */
    protected function userId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    protected function flash(string $type, string $message): void
    {
        FlashHelper::set($type, $message); // adapter si la signature diffère
    }

    protected function redirect(string $url): void
    {
        Flight::redirect($url);
    }

    protected function notFound(): void
    {
        Flight::notFound();
    }

    protected function logError(\Throwable $e): void
    {
        error_log('[MovieList] ' . $e->getMessage());
    }
}