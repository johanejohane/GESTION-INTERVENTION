<?php

declare(strict_types=1);

namespace app\utils;

use flight\Engine;

/**
 * Rend une vue à l'intérieur du layout commun (app/views/layout.php)
 * et retourne le HTML complet de la page.
 */
final class Page
{
    public static function render(Engine $app, string $viewName, array $data = [], string $title = ''): string
    {
        $engineView = $app->view();

        $user = Auth::user();

        // $user est disponible dans toutes les vues
        $content = $engineView->fetch($viewName, $data + ['user' => $user]);

        return $engineView->fetch('layout', [
            'content' => $content,
            'title'   => $title,
            'user'    => $user,
            'flashes' => Session::pullFlashes(),
        ]);
    }
}