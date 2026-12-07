<?php
namespace app\models;
use Flight;
use PDO;

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Flight::db();
    }
     public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email): bool {

        $stmt = $this->db->prepare("SELECT email FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return (bool) $stmt->fetchColumn();
    }
    
    public function nomExists(string $nom): bool
    {
        $stmt = $this->db->prepare('SELECT nom FROM users WHERE nom = :nom');
        $stmt->execute([':nom' => $nom]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Crée un compte (+ ses préférences par défaut) dans une transaction.
     * Le rôle vaut 'demandeur' par défaut : l'inscription publique ne permet
     * jamais de choisir un autre rôle.
     *
     * @return int identifiant du nouvel utilisateur
     */
  public function create(string $nom, string $email, string $passwordHash, string $role = 'demandeur'): int
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO users (nom, email, password, role)
                 VALUES (:nom, :email, :password, :role)'
            );
            $stmt->execute([
                ':nom'      => $nom,
                ':email'    => $email,
                ':password' => $passwordHash,
                ':role'     => $role,
            ]);
            $id = (int) $this->db->lastInsertId();

            $settings = $this->db->prepare('INSERT INTO user_settings (user_id) VALUES (:id)');
            $settings->execute([':id' => $id]);

            $this->db->commit();

            return $id;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function updatePassword(int $userId, string $passwordHash): void
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET password = :password, updated_at = CURRENT_TIMESTAMP WHERE id = :id"
        );
        $stmt->execute([':password' => $passwordHash, ':id' => $userId]);
    }
}