<?php

namespace app\controllers;

class DashboardController extends BaseController
{
    /** Tableau de bord selon le rôle (étape 11). */
    public function index(): void
    {
        $this->placeholder('Tableau de bord', 11);
    }
}