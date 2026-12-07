<?php

declare(strict_types=1);

namespace app\utils;

/**
 * Règles de validation. Chaque méthode retourne un message d'erreur ou null.
 * Les méthodes sont STATIQUES : elles sont appelées avec Validator::name(...).
 */
final class Validator
{
    public static function name(string $value): ?string
    {
        $length = mb_strlen($value);

        if ($length === 0) {
            return 'Le nom est obligatoire.';
        }
        if ($length < 2 || $length > 50) {
            return 'Le nom doit contenir entre 2 et 50 caractères.';
        }
        if (!preg_match("/^[\\p{L}\\p{N} .'\\-]+$/u", $value)) {
            return 'Le nom contient des caractères non autorisés.';
        }

        return null;
    }

    public static function email(string $value): ?string
    {
        if ($value === '') {
            return "L'adresse e-mail est obligatoire.";
        }
        if (strlen($value) > 190 || !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return "L'adresse e-mail n'est pas valide.";
        }

        return null;
    }

    public static function password(string $value): ?string
    {
        if ($value === '') {
            return 'Le mot de passe est obligatoire.';
        }
        if (strlen($value) < 8) {
            return 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        // bcrypt ignore tout ce qui dépasse 72 octets
        if (strlen($value) > 72) {
            return 'Le mot de passe ne doit pas dépasser 72 caractères.';
        }
        if (!preg_match('/\p{L}/u', $value) || !preg_match('/\d/', $value)) {
            return 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
        }

        return null;
    }
}