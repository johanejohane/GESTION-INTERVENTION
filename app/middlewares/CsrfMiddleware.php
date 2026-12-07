<?php

declare(strict_types=1);

namespace app\middlewares;

use app\utils\Csrf;
use flight\Engine;

/**
 * Vérifie le jeton CSRF de toute requête qui modifie des données
 * (POST, PUT, PATCH, DELETE). Jeton absent ou invalide : page 403.
 */
class CsrfMiddleware
{
    private const UNSAFE_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        $method = strtoupper((string) $this->app->request()->method);

        if (!in_array($method, self::UNSAFE_METHODS, true)) {
            return;
        }

        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

        if (!Csrf::verify(is_string($token) ? $token : null)) {
            $this->app->forbidden('Jeton de sécurité invalide ou expiré. Rechargez la page puis réessayez.');
            exit;
        }
    }
}