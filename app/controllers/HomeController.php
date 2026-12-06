<?php

namespace app\controllers;

class HomeController extends BaseController
{
    /** Accueil adapté au rôle (visiteur, demandeur, technicien, admin). */
    public function index(): void
    {
        $this->render('home', [], 'Accueil');
    }
}