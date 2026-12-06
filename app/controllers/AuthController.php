<?php

namespace app\controllers;

/**
 * Authentification. Squelette : la logique est écrite à l'étape 3.
 */
class AuthController extends BaseController
{
    public function showLogin(): void
    {
        $this->placeholder('Connexion', 3);
    }

    public function login(): void
    {
        $this->comingSoon(3, '/login');
    }

    public function showRegister(): void
    {
        $this->placeholder('Inscription', 3);
    }

    public function register(): void
    {
        $this->comingSoon(3, '/register');
    }

    public function logout(): void
    {
        $this->comingSoon(3);
    }

    public function showForgot(): void
    {
        $this->placeholder('Mot de passe oublié', 3);
    }

    public function forgot(): void
    {
        $this->comingSoon(3, '/forgot-password');
    }

    public function showReset(string $token): void
    {
        $this->placeholder('Réinitialisation du mot de passe', 3);
    }

    public function reset(string $token): void
    {
        $this->comingSoon(3, '/login');
    }
}