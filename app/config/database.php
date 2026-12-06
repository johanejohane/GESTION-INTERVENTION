<?php

declare(strict_types=1);

/**
 * Connexion PDO SQLite réutilisable (scripts CLI : database/init.php, tests…).
 *
 * Dans l'application web, la connexion est fournie par le service "db"
 * déclaré dans services.php (Flight::db()), avec les mêmes réglages.
 */
function createSqliteConnection(string $filePath): PDO
{
    $directory = dirname($filePath);

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $db = new PDO('sqlite:' . $filePath);

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // SQLite ignore les clés étrangères tant qu'on ne les active pas,
    // et ce réglage doit être refait à CHAQUE connexion.
    $db->exec('PRAGMA foreign_keys = ON');

    return $db;
}