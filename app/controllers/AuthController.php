<?php

namespace app\controllers;

use app\models\LoginAttemptModel;
use app\models\PasswordResetModel;
use app\models\UserModel;
use app\utils\Auth;
use app\utils\Csrf;
use app\utils\Mailer;
use app\utils\Session;
use app\utils\Validator;
use flight\Engine;

/**
 * Inscription, connexion, déconnexion et réinitialisation du mot de passe.
 */
class AuthController extends BaseController
{
    /** Hash factice : on fait toujours un password_verify, même si l'e-mail est inconnu. */
    private const DUMMY_HASH = '$2y$10$9Gc3OQEK1BWZSB/6FBzTZe.h77xDQ1b9SdFcp/4.bONSdqokEqy6q';

    private UserModel $users;
    private LoginAttemptModel $attempts;
    private PasswordResetModel $resets;

    public function __construct(Engine $app)
    {
        parent::__construct($app);
        $this->users    = new UserModel();
        $this->attempts = new LoginAttemptModel();
        $this->resets   = new PasswordResetModel();
    }

    /* ============================ Connexion ============================ */

    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
            return;
        }

        $this->render('auth/login', ['old' => [], 'errors' => []], 'Connexion');
    }

    public function login(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
            return;
        }

        $email    = strtolower($this->post('email'));
        $password = $this->post('password', false);
        $ip       = $_SERVER['REMOTE_ADDR'] ?? 'inconnue';
        $old      = ['email' => $email];

        if ($email === '' || $password === '') {
            $this->render('auth/login', [
                'old'    => $old,
                'errors' => ['general' => 'Veuillez saisir votre e-mail et votre mot de passe.'],
            ], 'Connexion', 422);
            return;
        }

        // Trop d'échecs récents : on refuse avant même de tester le mot de passe
        $minutes = $this->attempts->minutesLeft($email, $ip);
        if ($minutes > 0) {
            $this->render('auth/login', [
                'old'    => $old,
                'errors' => ['general' => "Trop de tentatives échouées. Réessayez dans {$minutes} minute(s)."],
            ], 'Connexion', 429);
            return;
        }

        $user = $this->users->findByEmail($email);

        $valid = password_verify($password, $user['password'] ?? self::DUMMY_HASH)
            && $user !== null
            && $user['deleted_at'] === null;

        if (!$valid) {
            $this->attempts->recordFailure($email, $ip);

            // Message volontairement identique : e-mail inconnu, mauvais mot de passe, compte désactivé
            $this->render('auth/login', [
                'old'    => $old,
                'errors' => ['general' => 'Identifiants invalides.'],
            ], 'Connexion', 401);
            return;
        }

        $this->attempts->clear($email, $ip);

        // Met à niveau le hash si l'algorithme par défaut de PHP a évolué
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            $this->users->updatePassword((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        Auth::login($user);

        $this->flash('success', 'Bienvenue, ' . $user['nom'] . ' !');
        $this->redirect($this->intendedUrl());
    }

    public function logout(): void
    {
        Auth::logout();

        $this->flash('success', 'Vous êtes déconnecté.');
        $this->redirect('/login');
    }

    /* ============================ Inscription ============================ */

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
            return;
        }

        $this->render('auth/register', ['old' => [], 'errors' => []], 'Inscription');
    }

    public function register(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
            return;
        }

        // Le champ "role" éventuellement envoyé par le client est ignoré :
        // un compte créé ici est TOUJOURS un demandeur.
        $nom          = $this->post('nom');
        $email        = strtolower($this->post('email'));
        $password     = $this->post('password', false);
        $confirmation = $this->post('password_confirmation', false);

        $errors = array_filter([
            'nom'      => Validator::name($nom),
            'email'    => Validator::email($email),
            'password' => Validator::password($password),
        ]);

        if (!isset($errors['password']) && $password !== $confirmation) {
            $errors['password_confirmation'] = 'La confirmation ne correspond pas au mot de passe.';
        }
        if (!isset($errors['nom']) && $this->users->nomExists($nom)) {
            $errors['nom'] = 'Ce nom est déjà utilisé.';
        }
        if (!isset($errors['email']) && $this->users->emailExists($email)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($errors === []) {
            try {
                $this->users->create($nom, $email, password_hash($password, PASSWORD_DEFAULT));
            } catch (\PDOException $e) {
                // Deux inscriptions simultanées : la contrainte UNIQUE de SQLite a le dernier mot
                if ($e->getCode() === '23000') {
                    $errors['email'] = 'Ce nom ou cette adresse e-mail est déjà utilisé.';
                } else {
                    throw $e;
                }
            }
        }

        if ($errors !== []) {
            $this->render('auth/register', [
                'old'    => ['nom' => $nom, 'email' => $email],   // jamais le mot de passe
                'errors' => $errors,
            ], 'Inscription', 422);
            return;
        }

        $this->flash('success', 'Compte créé avec succès. Vous pouvez maintenant vous connecter.');
        $this->redirect('/login');
    }

    /* ================= Mot de passe oublié / réinitialisation ================= */

    public function showForgot(): void
    {
        $this->render('auth/forgot', ['old' => [], 'errors' => [], 'devLink' => null], 'Mot de passe oublié');
    }

    public function forgot(): void
    {
        $email = strtolower($this->post('email'));
        $error = Validator::email($email);

        if ($error !== null) {
            $this->render('auth/forgot', [
                'old' => ['email' => $email], 'errors' => ['email' => $error], 'devLink' => null,
            ], 'Mot de passe oublié', 422);
            return;
        }

        $devLink = null;
        $user    = $this->users->findByEmail($email);

        if ($user !== null && $user['deleted_at'] === null) {
            $token = $this->resets->createFor((int) $user['id']);
            $link  = app_url('/reset-password/' . $token);

            Mailer::send(
                $user['email'],
                'Réinitialisation de votre mot de passe',
                "Bonjour {$user['nom']},\n\n"
                . "Pour choisir un nouveau mot de passe, ouvrez ce lien (valable "
                . PasswordResetModel::LIFETIME_MINUTES . " minutes) :\n{$link}\n\n"
                . "Si vous n'êtes pas à l'origine de cette demande, ignorez ce message."
            );

            // Mode test local : pas d'envoi réel, on affiche le lien (développement uniquement)
            if (is_dev()) {
                $devLink = $link;
            }
        }

        // Réponse identique que le compte existe ou non
        $this->flash('success', 'Si cette adresse correspond à un compte, un lien de réinitialisation a été envoyé.');

        if ($devLink !== null) {
            $this->render('auth/forgot', ['old' => [], 'errors' => [], 'devLink' => $devLink], 'Mot de passe oublié');
            return;
        }

        $this->redirect('/login');
    }

    public function showReset(string $token): void
    {
        if ($this->resets->findValid($token) === null) {
            $this->invalidTokenRedirect();
            return;
        }

        $this->render('auth/reset', ['token' => $token, 'errors' => []], 'Nouveau mot de passe');
    }

    public function reset(string $token): void
    {
        $reset = $this->resets->findValid($token);

        if ($reset === null) {
            $this->invalidTokenRedirect();
            return;
        }

        $password     = $this->post('password', false);
        $confirmation = $this->post('password_confirmation', false);

        $errors = array_filter(['password' => Validator::password($password)]);

        if (!isset($errors['password']) && $password !== $confirmation) {
            $errors['password_confirmation'] = 'La confirmation ne correspond pas au mot de passe.';
        }

        if ($errors !== []) {
            $this->render('auth/reset', ['token' => $token, 'errors' => $errors], 'Nouveau mot de passe', 422);
            return;
        }

        $userId = (int) $reset['user_id'];

        $this->users->updatePassword($userId, password_hash($password, PASSWORD_DEFAULT));
        $this->resets->invalidateAllFor($userId);          // le jeton ne sert qu'une fois
        $this->attempts->clearEmail($reset['email']);       // déblocage éventuel

        $this->flash('success', 'Mot de passe modifié. Vous pouvez vous connecter.');
        $this->redirect('/login');
    }

    /* ============================== Outils ============================== */

    private function invalidTokenRedirect(): void
    {
        $this->flash('error', 'Ce lien de réinitialisation est invalide ou a expiré. Faites une nouvelle demande.');
        $this->redirect('/forgot-password');
    }

    /** Page demandée avant la connexion, si c'est un chemin interne sûr. */
    private function intendedUrl(): string
    {
        $target = Session::get('intended');
        Session::forget('intended');

        if (is_string($target) && preg_match('#^/(?![/\\\\\r\n])#', $target)) {
            return $target;
        }

        return '/';
    }
}