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