<?php

namespace app\controllers;

use app\models\RequestModel;
use app\utils\Auth;
use flight\Engine;

class RequestController extends BaseController
{
    private RequestModel $requestModel;

    public function __construct(Engine $app)
    {
        parent::__construct($app);
        $this->requestModel = new RequestModel();
    }

    /** Liste des demandes (recherche, filtres, tri, pagination : étape 7). */
    public function index(): void
    {
        // Un demandeur ne voit QUE ses propres demandes
        $ownerId = Auth::hasRole(Auth::ROLE_DEMANDEUR) ? Auth::id() : null;

        $requests = $this->requestModel->getAllDemande($ownerId);

        $this->render('requests/index', ['requests' => $requests], 'Liste des demandes');
    }

    /** Détail d'une demande. */
    public function show(int $id): void
    {
        $request = $this->requestModel->getDemandeByID($id);

        if (!$request) {
            $this->notFound();
            return;                       // sans return, le code continuait et plantait
        }

        // Un demandeur ne doit jamais voir la demande d'un autre en changeant l'ID dans l'URL
        if (Auth::hasRole(Auth::ROLE_DEMANDEUR) && (int) $request['user_id'] !== Auth::id()) {
            $this->forbidden();
            return;
        }

        $this->render('requests/show', ['request' => $request], 'Demande #' . $request['id']);
    }

    /** Formulaire de création (étape 6). */
    public function create(): void
    {
        $this->placeholder('Nouvelle demande', 6);
    }

    /** Enregistrement d'une nouvelle demande (étape 6). */
    public function store(): void
    {
        $this->comingSoon(6, '/requests');
    }

    /** Formulaire de modification (étape 6). */
    public function edit(int $id): void
    {
        $this->placeholder('Modifier la demande #' . $id, 6);
    }

    /** Enregistrement d'une modification (étape 6). */
    public function update(int $id): void
    {
        $this->comingSoon(6, '/requests');
    }

    /** Annulation logique d'une demande en attente (étape 10). */
    public function cancel(int $id): void
    {
        $this->comingSoon(10, '/requests');
    }
}