<?php

use app\controllers\AdminController;
use app\controllers\AuthController;
use app\controllers\DashboardController;
use app\controllers\HomeController;
use app\controllers\ProfileController;
use app\controllers\RequestController;
use app\middlewares\AuthMiddleware;
use app\middlewares\CsrfMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\utils\Auth;
use flight\Engine;
use flight\net\Router;

/**
 * @var Router $router
 * @var Engine $app
 */

// Toutes les routes passent par SecurityHeadersMiddleware, et toutes les
// requêtes POST par CsrfMiddleware (jeton CSRF obligatoire)
$router->group('', function (Router $router) {

    /* ------------------------- Routes publiques ------------------------- */
    $router->get('/', [HomeController::class, 'index']);

    $router->get('/login', [AuthController::class, 'showLogin']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'showRegister']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->get('/forgot-password', [AuthController::class, 'showForgot']);
    $router->post('/forgot-password', [AuthController::class, 'forgot']);
    // Jeton : exactement 64 caractères hexadécimaux (sinon 404)
    $router->get('/reset-password/@token:[a-f0-9]{64}', [AuthController::class, 'showReset']);
    $router->post('/reset-password/@token:[a-f0-9]{64}', [AuthController::class, 'reset']);

    /* ------------------ Routes privées (utilisateur connecté) ------------------ */
    $router->group('', function (Router $router) {

        $router->post('/logout', [AuthController::class, 'logout']);

        $router->get('/dashboard', [DashboardController::class, 'index']);

        // Demandes : "/requests/new" est déclarée avant "/requests/@id"
        $router->get('/requests', [RequestController::class, 'index']);
        $router->get('/requests/new', [RequestController::class, 'create']);
        $router->post('/requests', [RequestController::class, 'store']);
        $router->get('/requests/@id:[0-9]+', [RequestController::class, 'show']);
        $router->get('/requests/@id:[0-9]+/edit', [RequestController::class, 'edit']);
        $router->post('/requests/@id:[0-9]+/edit', [RequestController::class, 'update']);
        $router->post('/requests/@id:[0-9]+/cancel', [RequestController::class, 'cancel']);

        // Profil
        $router->get('/profile', [ProfileController::class, 'show']);
        $router->post('/profile', [ProfileController::class, 'update']);
        $router->post('/profile/password', [ProfileController::class, 'updatePassword']);

        /* ------------------------ Routes admin uniquement ------------------------ */
        $router->group('/admin', function (Router $router) {
            $router->get('/users', [AdminController::class, 'users']);
            $router->get('/trash', [AdminController::class, 'trash']);
        }, [new RoleMiddleware([Auth::ROLE_ADMIN])]);

    }, [AuthMiddleware::class]);

}, [SecurityHeadersMiddleware::class, CsrfMiddleware::class]);