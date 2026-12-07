<?php

declare(strict_types=1);

namespace app\utils;

/**
 * État d'authentification, connexion / déconnexion et rôles.
 */
final class Auth
{
    public const ROLE_DEMANDEUR  = 'demandeur';
    public const ROLE_TECHNICIEN = 'technicien';
    public const ROLE_ADMIN      = 'admin';

    public const ROLES = [
        self::ROLE_DEMANDEUR,
        self::ROLE_TECHNICIEN,
        self::ROLE_ADMIN,
    ];

    /** Ouvre la session d'un utilisateur (ligne de la table users). */
    public static function login(array $user): void
    {
        // Nouvel identifiant de session : empêche la fixation de session
        Session::regenerate();
        Csrf::regenerate();

        Session::set('user', [
            'id'    => (int) $user['id'],
            'nom'   => $user['nom'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);
    }

    public static function logout(): void
    {
        Session::clear();
    }

    /** Utilisateur connecté : ['id', 'nom', 'email', 'role'] ou null. */
    public static function user(): ?array
    {
        $user = Session::get('user');

        return is_array($user) ? $user : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();

        return $user === null ? null : (int) $user['id'];
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    /** Vrai si l'utilisateur connecté a l'un des rôles donnés. */
    public static function hasRole(string ...$roles): bool
    {
        $role = self::role();

        return $role !== null && in_array($role, $roles, true);
    }
}