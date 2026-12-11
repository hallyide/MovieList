<?php

declare(strict_types=1);

namespace app\helpers;

class ValidationHelper
{
    public static function required(array $data, array $fields): array
    {
        $errors = [];
        foreach ($fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                $errors[$field] = 'Le champ ' . $field . ' est obligatoire.';
            }
        }
        return $errors;
    }

    public static function email(string $email): ?string
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'L\'adresse e-mail n\'est pas valide.';
        }
        return null;
    }

    public static function passwordLength(string $password, int $min = 8): ?string
    {
        if (strlen($password) < $min) {
            return 'Le mot de passe doit contenir au moins ' . $min . ' caractères.';
        }
        return null;
    }

    public static function confirmPassword(string $password, string $confirmation): ?string
    {
        if ($password !== $confirmation) {
            return 'Les mots de passe ne correspondent pas.';
        }
        return null;
    }

    public static function note(?string $note): ?string
    {
        if ($note === '' || $note === null) {
            return null;
        }
        $val = (float)$note;
        if ($val < 0 || $val > 10) {
            return 'La note doit être comprise entre 0 et 10.';
        }
        return null;
    }

    public static function year(?int $annee): ?string
    {
        if ($annee === null) {
            return null;
        }
        if ($annee < 1888 || $annee > 2100) {
            return 'L\'année doit être comprise entre 1888 et 2100.';
        }
        return null;
    }
}
