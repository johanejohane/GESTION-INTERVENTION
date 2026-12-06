<?php

namespace app\controllers;

/**
 * Administration. Toutes ces routes sont réservées au rôle admin
 * (RoleMiddleware dans routes.php).
 */
class AdminController extends BaseController
{
    /** Gestion des utilisateurs (étape 9). */
    public function users(): void
    {
        $this->placeholder('Gestion des utilisateurs', 9);
    }

    /** Corbeille des demandes supprimées (étape 10). */
    public function trash(): void
    {
        $this->placeholder('Corbeille', 10);
    }
}