<?php

declare(strict_types=1);

/**
 * Fonctions utilitaires globales, utilisables dans les vues.
 * Chargées une seule fois par bootstrap.php.
 */

if (!function_exists('e')) {
    /** Échappe une valeur pour l'affichage HTML (protection XSS). */
    function e(mixed $value = null): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Construit une URL interne : url('/requests', ['page' => 2]). */
    function url(string $path = '/', array $query = []): string
    {
        $base = rtrim((string) (Flight::get('flight.base_url') ?? '/'), '/');
        $url  = $base . '/' . ltrim($path, '/');

        return $query === [] ? $url : $url . '?' . http_build_query($query);
    }
}

if (!function_exists('csp_nonce')) {
    /** Nonce CSP de la requête courante (pour les balises <script>). */
    function csp_nonce(): string
    {
        return (string) Flight::get('csp_nonce');
    }
}

if (!function_exists('current_path')) {
    /** Chemin de la requête courante, sans la query string. */
    function current_path(): string
    {
        $path = parse_url((string) Flight::request()->url, PHP_URL_PATH);

        return is_string($path) && $path !== '' ? $path : '/';
    }
}

if (!function_exists('is_current')) {
    /** Vrai si la page courante est $path (ou une sous-page de $path). */
    function is_current(string $path): bool
    {
        $current = current_path();

        if ($path === '/') {
            return $current === '/';
        }

        return $current === $path || str_starts_with($current, $path . '/');
    }
}

if (!function_exists('status_label')) {
    function status_label(?string $status): string
    {
        return [
            'en_attente' => 'En attente',
            'en_cours'   => 'En cours',
            'terminee'   => 'Terminée',
            'rejetee'    => 'Rejetée',
        ][$status ?? ''] ?? (string) $status;
    }
}

if (!function_exists('priority_label')) {
    function priority_label(?string $priority): string
    {
        return [
            'basse'   => 'Basse',
            'normale' => 'Normale',
            'urgente' => 'Urgente',
        ][$priority ?? ''] ?? (string) $priority;
    }
}

if (!function_exists('format_date')) {
    /** Affiche une date SQLite (UTC) au format jj/mm/aaaa hh:mm. */
    function format_date(?string $date): string
    {
        $timestamp = $date ? strtotime($date . ' UTC') : false;

        return $timestamp === false ? '' : date('d/m/Y H:i', $timestamp);
    }
}


if (!function_exists('app_env')) {
    /** Environnement courant : 'development' ou 'production'. */
    function app_env(): string
    {
        return (string) (Flight::get('app.env') ?? 'development');
    }
}

if (!function_exists('is_dev')) {
    function is_dev(): bool
    {
        return app_env() === 'development';
    }
}

if (!function_exists('app_url')) {
    /** URL absolue basée sur app.url du config (jamais sur l'en-tête Host). */
    function app_url(string $path = '/'): string
    {
        return rtrim((string) Flight::get('app.url'), '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_field')) {
    /** Champ caché contenant le jeton CSRF : à mettre dans CHAQUE formulaire POST. */
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(\app\utils\Csrf::token()) . '">';
    }
}

if (!function_exists('field_error')) {
    /** Message d'erreur affiché sous un champ de formulaire. */
    function field_error(array $errors, string $field): string
    {
        if (!isset($errors[$field])) {
            return '';
        }

        return '<p class="field-error" id="' . e($field) . '-error">' . e($errors[$field]) . '</p>';
    }
}

if (!function_exists('field_attrs')) {
    /** Attributs d'accessibilité d'un champ en erreur. */
    function field_attrs(array $errors, string $field): string
    {
        return isset($errors[$field])
            ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"'
            : '';
    }
}