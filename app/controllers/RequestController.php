<?php
namespace App\Controllers;
use app\models\RequestModel;
use flight\Engine;


Class RequestController extends BaseController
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
        $requests = $this->requestModel->getAllDemande();
        $this->render('request/index', ['requests' => $requests], 'Liste des demandes');
    }

    public function show(int $id):void{
        $request = $this->requestModel->getDemandeByID($id);
        if(!$request){
            $this->notFound();
        }
        $this->render('request/show', ['request' => $request],  'Demande #' . $request['id']);
    }
    //formulaire de creation de demande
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