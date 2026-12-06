<?php

declare(strict_types=1);

namespace app\middlewares;

use app\utils\Auth;
use app\utils\Session;
use flight\Engine;

/**
 * Réserve un groupe de routes à certains rôles.
 *
 *   new RoleMiddleware([Auth::ROLE_ADMIN])
 *
 * Non connecté : redirection vers /login. Mauvais rôle : page 403.
 * Le contrôle est fait côté serveur, cacher un lien ne protège pas une route.
 */
class RoleMiddleware
{
    /** @param string[] $roles */
    public function __construct(private array $roles, private ?Engine $app = null)
    {
        $this->app ??= \Flight::app();
    }

    public function before(array $params): void
    {
        if (!Auth::check()) {
            Session::flash('error', 'Veuillez vous connecter pour accéder à cette page.');
            $this->app->redirect('/login');
            exit;
        }

        if (!Auth::hasRole(...$this->roles)) {
            $this->app->forbidden();
            exit;
        }
    }
}