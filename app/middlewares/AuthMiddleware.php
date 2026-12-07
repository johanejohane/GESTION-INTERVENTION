<?php

declare(strict_types=1);

namespace app\middlewares;

use app\utils\Auth;
use app\utils\Session;
use flight\Engine;

/**
 * Bloque l'accès aux routes privées : un visiteur non connecté
 * est redirigé vers /login.
 */
class AuthMiddleware
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function before(array $params): void
    {
        if (Auth::check()) {
            return;
        }

        // Après connexion, on ramène l'utilisateur sur la page demandée (GET uniquement)
        if (strtoupper((string) $this->app->request()->method) === 'GET') {
            Session::set('intended', (string) $this->app->request()->url);
        }

        Session::flash('error', 'Veuillez vous connecter pour accéder à cette page.');
        $this->app->redirect('/login');
        exit;
    }
}