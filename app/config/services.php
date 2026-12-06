<?php

use flight\Engine;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;

$ds = DIRECTORY_SEPARATOR;

/*********************************************
 *         FlightPHP Service Setup           *
 *********************************************
 * Ce fichier enregistre les services et intégrations
 * de l'application FlightPHP.
 *
 * @var array  $config  Vient de config.php
 * @var Engine $app     Instance de l'application FlightPHP
 **********************************************/

/*********************************************
 *           Tracy Debugger Setup            *
 *********************************************
 * Docs: https://tracy.nette.org/
 **********************************************/
// Tracy uniquement en développement. En production, les erreurs sont gérées
// par la page 500 générique (errors.php) et écrites dans app/log/error.log.
if (($config['app']['env'] ?? 'development') === 'development') {
    Debugger::enable(); // Détecte automatiquement l'environnement
    Debugger::$logDirectory = __DIR__ . $ds . '..' . $ds . 'log'; // Dossier des logs
    Debugger::$strictMode = true; // Afficher toutes les erreurs

    if (Debugger::$showBar === true && php_sapi_name() !== 'cli') {
        (new TracyExtensionLoader($app)); // Extensions Tracy pour FlightPHP
    }
}

/**********************************************
 *           Database Service Setup           *
 **********************************************
 * IMPORTANT : register() attend un NOM DE CLASSE (string), pas une closure.
 * Ici on enregistre la classe PDO avec ses paramètres de construction, et le
 * 4e argument (callback) est exécuté juste après la création de la connexion.
 * La connexion est créée une seule fois, à la première utilisation de Flight::db().
 **********************************************/
$dbFile = $config['database']['file_path'];

if (!is_dir(dirname($dbFile))) {
    mkdir(dirname($dbFile), 0755, true);
}

$app->register('db', PDO::class, ['sqlite:' . $dbFile], function (PDO $db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
});

/**********************************************
 *         Third-Party Integrations           *
 **********************************************/
// Ajoute d'autres services ici si besoin.