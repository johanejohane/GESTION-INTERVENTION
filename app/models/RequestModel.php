<?php

namespace app\models;
use Flight;
use PDO;
class RequestModel{
private PDO $db;
public function __construct()
    {
        $this->db = Flight::db();
    }
      /**
     * Récupérer toutes les demandes
     * avec le nom du demandeur et du technicien.
     */

    public function getAllDemande()    {
        $sql  = " SELECT requests.id,
        requests.title,
        requests.description,
        requests.category,
        requests.priority,
        requests.status,
        requests.created_at,
        demandeur.nom AS demandeur ,
        technicien.nom AS technicien
        FROM requests
        JOIN users AS demandeur ON requests.user_id = demandeur.id 
        LEFT JOIN users AS technicien ON requests.technician_id = technicien.id
        ORDER BY requests.created_at DESC ";
        return $this->db->query($sql)->fetchAll();
    }

    public function getDemandeByID(int $id)
    {
        $sql = "SELECT requests.*, demandeur.nom AS demandeur ,technicien.nom AS technicien
        FROM requests JOIN users AS demandeur ON requests.user_id = demandeur.id 
        LEFT JOIN   users AS technicien ON requests.technician_id = technicien.id WHERE requests.id = :id";
        $stmt= $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return  $stmt->fetch();
    }
}