<?php

declare(strict_types=1);

namespace app\utils;

/**
 * Protection CSRF par jeton de session.
 * Le jeton est vérifié automatiquement sur toutes les requêtes POST par
 * CsrfMiddleware ; chaque formulaire doit contenir <?= csrf_field() ?>.
 */
final class Csrf
{
    private const KEY = 'csrf_token';

    public static function token(): string
    {
        $token = Session::get(self::KEY);

        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::set(self::KEY, $token);
        }

        return $token;
    }

    public static function verify(?string $token): bool
    {
        $expected = Session::get(self::KEY);

        return is_string($expected) && $expected !== ''
            && is_string($token) && hash_equals($expected, $token);
    }

    /** Nouveau jeton (après connexion). */
    public static function regenerate(): void
    {
        Session::forget(self::KEY);
        self::token();
    }
}