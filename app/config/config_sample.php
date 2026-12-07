<?php
$ds = DIRECTORY_SEPARATOR;
/**********************************************
 *      FlightPHP Skeleton Sample Config      *
 **********************************************
 *
 * Copy this file to config.php and update values as needed.
 * All settings are required unless marked as optional.
 *
 * Example:
 *   cp app/config/config_sample.php app/config/config.php
 *
 * This file is NOT tracked by git. Store sensitive credentials here.
 **********************************************/

/**********************************************
 *         Application Environment            *
 **********************************************/
// Set your timezone (e.g., 'America/New_York', 'UTC')
date_default_timezone_set('UTC');

// Environnement : 'development' (Tracy actif, erreurs détaillées) ou 'production'
// (pages d'erreur génériques, détails écrits dans app/log/error.log).
// Peut être imposé par la variable d'environnement APP_ENV.
$appEnv = getenv('APP_ENV') ?: 'development';

// Error reporting level (E_ALL recommended for development)
error_reporting(E_ALL);
// Ne jamais afficher les erreurs PHP au visiteur en production
ini_set('display_errors', $appEnv === 'production' ? '0' : '1');

// Character encoding
if (function_exists('mb_internal_encoding') === true) {
	mb_internal_encoding('UTF-8');
}

// Default Locale Change as needed or feel free to remove.
if (function_exists('setlocale') === true) {
	setlocale(LC_ALL, 'en_US.UTF-8');
}

/**********************************************
 *           FlightPHP Core Settings          *
 **********************************************/

// Get the $app var to use below
if (empty($app) === true) {
	$app = Flight::app();
}

// This autoloads your code in the app directory so you don't have to require_once everything
// You'll need to namespace your classes with "app\folder\" to include them properly
$app->path(__DIR__ . $ds . '..' . $ds . '..');

// Core config variables
$app->set('flight.base_url', '/',);           // Base URL for your app. Change if app is in a subdirectory (e.g., '/myapp/')
$app->set('flight.case_sensitive', false);    // Set true for case sensitive routes. Default: false
$app->set('flight.log_errors', true);         // Log errors to file. Recommended: true in production
$app->set('flight.handle_errors', $appEnv === 'production'); // Dev : Tracy gère les erreurs. Production : page 500 générique (errors.php)
$app->set('flight.views.path', __DIR__ . $ds . '..' . $ds . 'views'); // Path to views/templates
$app->set('flight.views.extension', '.php');  // View file extension (e.g., '.php', '.latte')
$app->set('flight.content_length', false);    // Send content length header. Usually false unless required by proxy

// Generate a CSP nonce for each request and store in $app
$nonce = bin2hex(random_bytes(16));
$app->set('csp_nonce', $nonce);

/**********************************************
 *           User Configuration               *
 **********************************************/
return [
	'app' => [
		'name' => 'Gestion des interventions',
		'env'  => $appEnv,
		// URL publique de l'application (liens des e-mails de réinitialisation).
		// Peut être imposée par la variable d'environnement APP_URL.
		'url'  => getenv('APP_URL') ?: 'http://localhost:8000',
	],

	/**************************************
	 *         Database Settings          *
	 **************************************/
	'database' => [
		'driver' => 'sqlite',
    	'file_path' => dirname(__DIR__, 2) . '/storage/app.sqlite',
		// MySQL Example:
		// 'host'     => 'localhost',      // Database host (e.g., 'localhost', 'db.example.com')
		// 'dbname'   => 'your_db_name',   // Database name (e.g., 'flightphp')
		// 'user'     => 'your_username',  // Database user (e.g., 'root')
		// 'password' => 'your_password',  // Database password (never commit real passwords)

		// SQLite Example:
		// 'file_path' => __DIR__ . $ds . '..' . $ds . 'database.sqlite', // Path to SQLite file
	],

	// Google OAuth Credentials
	// 'google_oauth' => [
	//     'client_id'     => 'your_client_id',     // Google API client ID
	//     'client_secret' => 'your_client_secret', // Google API client secret
	//     'redirect_uri'  => 'your_redirect_uri',  // Redirect URI for OAuth callback
	// ],

	// Add more configuration sections below as needed
];