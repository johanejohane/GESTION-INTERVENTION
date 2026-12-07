<?php

namespace app\models;

use Flight;
use PDO;

/**
 * Jetons de réinitialisation de mot de passe.
 * Le jeton en clair n'existe que dans le lien envoyé : la base ne contient
 * que son empreinte SHA-256.
 */
class PasswordResetModel
{
    public const LIFETIME_MINUTES = 60;

    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Crée un jeton pour l'utilisateur (les anciens jetons non utilisés sont
     * invalidés) et retourne le jeton EN CLAIR, à mettre dans le lien.
     */
    public function createFor(int $userId): string
    {
        $token = bin2hex(random_bytes(32));

        $this->db->beginTransaction();

        try {
            $this->invalidateAllFor($userId);

            $stmt = $this->db->prepare(
                'INSERT INTO password_resets (user_id, token_hash, expires_at)
                 VALUES (:user_id, :hash, :expires)'
            );
            $stmt->execute([
                ':user_id' => $userId,
                ':hash'    => self::hashToken($token),
                ':expires' => gmdate('Y-m-d H:i:s', time() + self::LIFETIME_MINUTES * 60),
            ]);

            $this->db->commit();
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }

        return $token;
    }

    /** Jeton valide (existant, non utilisé, non expiré) avec l'e-mail du compte, ou null. */
    public function findValid(string $token): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT password_resets.*, users.email
             FROM password_resets
             JOIN users ON users.id = password_resets.user_id
             WHERE token_hash = :hash
               AND used_at IS NULL
               AND expires_at > :now
               AND users.deleted_at IS NULL'
        );
        $stmt->execute([':hash' => self::hashToken($token), ':now' => gmdate('Y-m-d H:i:s')]);

        return $stmt->fetch() ?: null;
    }

    /** Marque comme utilisés tous les jetons en attente d'un utilisateur. */
    public function invalidateAllFor(int $userId): void
    {
        $stmt = $this->db->prepare(
            'UPDATE password_resets SET used_at = :now WHERE user_id = :id AND used_at IS NULL'
        );
        $stmt->execute([':now' => gmdate('Y-m-d H:i:s'), ':id' => $userId]);
    }
}