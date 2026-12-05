
<?php

$config = require __DIR__ . '/config.php';

$dbConfig = $config['database'];

if ($dbConfig['driver'] !== 'sqlite') {
    throw new RuntimeException('Pilote de base de données non supporté.');
}

$dbPath = $dbConfig['file_path'];

$dbDirectory = dirname($dbPath);

if (!is_dir($dbDirectory)) {
    mkdir($dbDirectory, 0755, true);
}

$db = new PDO('sqlite:' . $dbPath);

$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

$db->exec('PRAGMA foreign_keys = ON');

return $db;
