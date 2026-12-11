<<<<<<< HEAD
<?php

declare(strict_types=1);

namespace app\helpers;

class FlashHelper
{
    public static function set(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    public static function get(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    public static function has(): bool
    {
        return isset($_SESSION['flash']);
    }
}
=======
<?php
declare(strict_types=1);

namespace app\helpers;

class FlashHelper
{
    private const KEY = 'flash_messages';

    private static function ensureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Ajoute un message. $type : 'success' | 'error' | 'info' */
    public static function set(string $type, string $message): void
    {
        self::ensureSession();
        $_SESSION[self::KEY][] = ['type' => $type, 'message' => $message];
    }

    /** Raccourcis */
    public static function success(string $message): void { self::set('success', $message); }
    public static function error(string $message): void   { self::set('error', $message); }
    public static function info(string $message): void    { self::set('info', $message); }

    /** Récupère tous les messages puis les supprime (affichage unique). */
    public static function pull(): array
    {
        self::ensureSession();
        $messages = $_SESSION[self::KEY] ?? [];
        unset($_SESSION[self::KEY]);
        return $messages;
    }

    public static function has(): bool
    {
        self::ensureSession();
        return !empty($_SESSION[self::KEY]);
    }
}
>>>>>>> 08fff17bb9a90c3a81471f2b41b6d411da384970
