<?php

namespace app\models;

use Flight;
use PDO;

/**
 * Limitation des tentatives de connexion échouées.
 *  - 5 échecs pour un même e-mail depuis une même IP en 15 minutes, ou
 *  - 20 échecs depuis une même IP en 15 minutes
 * => connexion bloquée jusqu'à la fin de la fenêtre.
 */
class LoginAttemptModel
{
    public const WINDOW_MINUTES = 15;
    public const MAX_PER_EMAIL  = 5;
    public const MAX_PER_IP     = 20;

    private PDO $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    public function recordFailure(string $email, string $ip): void
    {
        $stmt = $this->db->prepare('INSERT INTO login_attempts (email, ip) VALUES (:email, :ip)');
        $stmt->execute([':email' => $email, ':ip' => $ip]);
    }

    public function clear(string $email, string $ip): void
    {
        $stmt = $this->db->prepare('DELETE FROM login_attempts WHERE email = :email AND ip = :ip');
        $stmt->execute([':email' => $email, ':ip' => $ip]);
    }

    /** Efface les échecs d'un e-mail (après une réinitialisation de mot de passe). */
    public function clearEmail(string $email): void
    {
        $stmt = $this->db->prepare('DELETE FROM login_attempts WHERE email = :email');
        $stmt->execute([':email' => $email]);
    }

    /** Minutes restantes avant de pouvoir réessayer (0 = pas de blocage). */
    public function minutesLeft(string $email, string $ip): int
    {
        // Nettoyage des anciennes entrées
        $this->db->exec("DELETE FROM login_attempts WHERE attempted_at < datetime('now', '-1 day')");

        $window = '-' . self::WINDOW_MINUTES . ' minutes';

        $byEmail = $this->db->prepare(
            "SELECT COUNT(*) AS n, MIN(attempted_at) AS first_at FROM login_attempts
             WHERE email = :email AND ip = :ip AND attempted_at > datetime('now', :window)"
        );
        $byEmail->execute([':email' => $email, ':ip' => $ip, ':window' => $window]);
        $a = $byEmail->fetch();

        $byIp = $this->db->prepare(
            "SELECT COUNT(*) AS n, MIN(attempted_at) AS first_at FROM login_attempts
             WHERE ip = :ip AND attempted_at > datetime('now', :window)"
        );
        $byIp->execute([':ip' => $ip, ':window' => $window]);
        $b = $byIp->fetch();

        $firstAt = null;
        if ((int) $a['n'] >= self::MAX_PER_EMAIL) {
            $firstAt = $a['first_at'];
        } elseif ((int) $b['n'] >= self::MAX_PER_IP) {
            $firstAt = $b['first_at'];
        }

        if ($firstAt === null) {
            return 0;
        }

        $unlockAt = strtotime($firstAt . ' UTC') + self::WINDOW_MINUTES * 60;

        return max(1, (int) ceil(($unlockAt - time()) / 60));
    }
}