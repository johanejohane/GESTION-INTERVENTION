<?php

namespace app\models;

use Flight;
use PDO;

class RequestModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    /**
     * Demandes non supprimées, avec le nom du demandeur et du technicien.
     * $ownerId : si fourni, seulement les demandes de cet utilisateur (rôle demandeur).
     */
    public function getAllDemande(?int $ownerId = null): array
    {
        $sql = "SELECT requests.id,
                       requests.title,
                       requests.description,
                       requests.category,
                       requests.priority,
                       requests.status,
                       requests.created_at,
                       demandeur.nom  AS demandeur,
                       technicien.nom AS technicien
                FROM requests
                JOIN users AS demandeur ON requests.user_id = demandeur.id
                LEFT JOIN users AS technicien ON requests.technician_id = technicien.id
                WHERE requests.deleted_at IS NULL";

        $params = [];
        if ($ownerId !== null) {
            $sql .= ' AND requests.user_id = :owner';
            $params[':owner'] = $ownerId;
        }

        $sql .= ' ORDER BY requests.created_at DESC, requests.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /** Une demande non supprimée (ou null si elle n'existe pas). */
    public function getDemandeByID(int $id): ?array
    {
        $sql = "SELECT requests.*,
                       demandeur.nom  AS demandeur,
                       technicien.nom AS technicien
                FROM requests
                JOIN users AS demandeur ON requests.user_id = demandeur.id
                LEFT JOIN users AS technicien ON requests.technician_id = technicien.id
                WHERE requests.id = :id AND requests.deleted_at IS NULL";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch() ?: null;
    }
}