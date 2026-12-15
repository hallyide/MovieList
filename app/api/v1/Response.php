<?php

declare(strict_types=1);

namespace app\api\v1;

use Flight;

final class Response
{
    // Réponse JSON générale
    public static function json(
        bool $success,
        string $message,
        mixed $data = null,
        int $status = 200
    ): void {
        $response = [
            'success' => $success,
            'message' => $message
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        Flight::json($response, $status);
    }

    // 200 : Succès
    public static function success(
        string $message = 'Opération réussie.',
        mixed $data = null
    ): void {
        self::json(true, $message, $data, 200);
    }

    // 201 : Ressource créée
    public static function created(
        string $message = 'Ressource créée avec succès.',
        mixed $data = null
    ): void {
        self::json(true, $message, $data, 201);
    }

    // 204 : Aucun contenu
    public static function noContent(): void
    {
        Flight::response()->status(204);
    }

    // 400 : Mauvaise requête
    public static function badRequest(
        string $message = 'Requête invalide.'
    ): void {
        self::json(false, $message, null, 400);
    }

    // 401 : Non authentifié
    public static function unauthorized(
        string $message = 'Authentification requise.'
    ): void {
        self::json(false, $message, null, 401);
    }

    // 403 : Accès interdit
    public static function forbidden(
        string $message = 'Accès interdit.'
    ): void {
        self::json(false, $message, null, 403);
    }

    // 404 : Ressource introuvable
    public static function notFound(
        string $message = 'Ressource introuvable.'
    ): void {
        self::json(false, $message, null, 404);
    }

    // 405 : Méthode HTTP non autorisée
    public static function methodNotAllowed(
        string $message = 'Méthode HTTP non autorisée.'
    ): void {
        self::json(false, $message, null, 405);
    }

    // 409 : Conflit
    public static function conflict(
        string $message = 'Conflit avec une ressource existante.'
    ): void {
        self::json(false, $message, null, 409);
    }

    // 415 : Type de contenu non supporté
    public static function unsupportedMediaType(
        string $message = 'Type de contenu non supporté.'
    ): void {
        self::json(false, $message, null, 415);
    }

    // 422 : Erreur de validation
    public static function validationError(
        string $message = 'Données invalides.',
        array $errors = []
    ): void {
        self::json(false, $message, [
            'errors' => $errors
        ], 422);
    }

    // 429 : Trop de requêtes
    public static function tooManyRequests(
        string $message = 'Trop de requêtes. Réessayez plus tard.'
    ): void {
        self::json(false, $message, null, 429);
    }

    // 500 : Erreur interne du serveur
    public static function serverError(
        string $message = 'Une erreur interne est survenue.'
    ): void {
        self::json(false, $message, null, 500);
    }

    // 503 : Service indisponible
    public static function serviceUnavailable(
        string $message = 'Service temporairement indisponible.'
    ): void {
        self::json(false, $message, null, 503);
    }
}
