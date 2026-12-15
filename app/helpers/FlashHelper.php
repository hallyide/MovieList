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

    public static function pull(): array
    {
        $flash = self::get();
        return $flash === null ? [] : [$flash];
    }

    public static function has(): bool
    {
        return isset($_SESSION['flash']);
    }
}
?>
