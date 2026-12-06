<?php

namespace app\controllers;

class ProfileController extends BaseController
{
    /** Affichage du profil et des préférences (étape 12). */
    public function show(): void
    {
        $this->placeholder('Mon profil', 12);
    }

    public function update(): void
    {
        $this->comingSoon(12, '/profile');
    }

    public function updatePassword(): void
    {
        $this->comingSoon(12, '/profile');
    }
}