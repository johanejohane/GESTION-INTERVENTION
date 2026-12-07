<?php

use app\utils\Page;
use flight\Engine;

/**
 * Pages d'erreur 403, 404 et 500.
 * Aucun détail technique (SQL, chemins, trace) n'est affiché au visiteur.
 *
 * @var Engine $app
 * @var array  $config
 */

// 404 : route ou ressource inconnue
$app->map('notFound', function () use ($app): void {
    $app->response()
        ->clearBody()
        ->status(404)
        ->write(Page::render($app, 'errors/404', [], 'Page introuvable'))
        ->send();
});

// 403 : accès refusé (utilisable partout : $app->forbidden())
$app->map('forbidden', function (?string $message = null) use ($app): void {
    $app->response()
        ->clearBody()
        ->status(403)
        ->write(Page::render($app, 'errors/403', ['message' => $message], 'Accès refusé'))
        ->send();
});

// 500 : erreur serveur. Utilisé quand flight.handle_errors est actif
// (production). En développement, c'est Tracy qui affiche l'erreur.
$app->map('error', function (Throwable $e) use ($app): void {
    $logFile = __DIR__ . '/../log/error.log';

    @error_log(sprintf(
        "[%s] %s: %s in %s:%d\n%s\n\n",
        date('Y-m-d H:i:s'),
        get_class($e),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    ), 3, $logFile);

    try {
        $html = Page::render($app, 'errors/500', [], 'Erreur serveur');
    } catch (Throwable $t) {
        $html = '<h1>Erreur serveur</h1><p>Une erreur est survenue. Veuillez réessayer plus tard.</p>';
    }

    $app->response()
        ->clearBody()
        ->status(500)
        ->write($html)
        ->send();
});