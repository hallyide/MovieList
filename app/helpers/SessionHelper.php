<?php

declare(strict_types=1);

namespace app\helpers;

class SessionHelper
{
    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $sessionPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'log' . DIRECTORY_SEPARATOR . 'sessions';
            if (!is_dir($sessionPath) && !mkdir($sessionPath, 0775, true) && !is_dir($sessionPath)) {
                throw new \RuntimeException('Unable to create session directory: ' . $sessionPath);
            }
            ini_set('session.save_path', $sessionPath);
            ini_set('session.cookie_httponly', '1');
            ini_set('session.cookie_secure', '0');
            ini_set('session.use_only_cookies', '1');
            session_start();
        }
    }

    public static function setUser(array $utilisateur): void
    {
        $_SESSION['user'] = [
            'id'       => (int)$utilisateur['id'],
            'nom'      => $utilisateur['nom'],
            'prenom'   => $utilisateur['prenom'],
            'email'    => $utilisateur['email'],
            'role'     => $utilisateur['role'],
        ];
        session_regenerate_id(true);
    }

    public static function getUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function isConnected(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function getRole(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function getId(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        session_destroy();
    }

    public static function updateUser(array $utilisateur): void
    {
        if (!isset($_SESSION['user'])) {
            return;
        }
        $_SESSION['user']['nom'] = $utilisateur['nom'];
        $_SESSION['user']['prenom'] = $utilisateur['prenom'];
        $_SESSION['user']['email'] = $utilisateur['email'];
        $_SESSION['user']['role'] = $utilisateur['role'];
    }
}
