<?php

declare(strict_types=1);

namespace app\helpers;

use Flight;

final class RoleHelper
{
    public const UTILISATEUR = 'UTILISATEUR';
    public const GESTIONNAIRE = 'GESTIONNAIRE';
    public const ADMIN = 'ADMIN';

    private const LEVELS = [
        'VISITEUR' => 0,
        self::UTILISATEUR => 1,
        self::GESTIONNAIRE => 2,
        self::ADMIN => 3,
    ];

    /** Return the current role, refreshing it from the database when signed in. */
    public static function current(): string
    {
        SessionHelper::init();
        $user = SessionHelper::getUser();
        if ($user === null) {
            return 'VISITEUR';
        }

        $stmt = Flight::db()->prepare(
            'SELECT id, nom, prenom, email, role, actif FROM UTILISATEUR WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => (int) $user['id']]);
        $freshUser = $stmt->fetch();

        if (!$freshUser || (int) $freshUser['actif'] !== 1) {
            SessionHelper::destroy();
            return 'VISITEUR';
        }

        SessionHelper::updateUser($freshUser);
        return isset(self::LEVELS[$freshUser['role']]) ? $freshUser['role'] : 'VISITEUR';
    }

    public static function is(string $role): bool
    {
        return self::current() === $role;
    }

    public static function atLeast(string $role): bool
    {
        $currentLevel = self::LEVELS[self::current()] ?? 0;
        $requiredLevel = self::LEVELS[$role] ?? PHP_INT_MAX;
        return $currentLevel >= $requiredLevel;
    }
}
