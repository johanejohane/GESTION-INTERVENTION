<?php

declare(strict_types=1);

/**
 * Initialisation de la base SQLite.
 *
 *   php database/init.php           crée les tables manquantes + données de démo
 *   php database/init.php --fresh   supprime la base puis la recrée entièrement
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Script réservé à la ligne de commande.');
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/config/database.php';

$config   = require __DIR__ . '/../app/config/config.php';
$dbPath   = $config['database']['file_path'];
$schema   = __DIR__ . '/schema.sql';
$fresh    = in_array('--fresh', $argv ?? [], true);

if ($fresh) {
    foreach ([$dbPath, $dbPath . '-wal', $dbPath . '-shm'] as $file) {
        if (is_file($file)) {
            unlink($file);
        }
    }
    echo "Ancienne base supprimée.\n";
}

try {
    $db = createSqliteConnection($dbPath);

    // 1. Tables, contraintes et index
    $db->exec((string) file_get_contents($schema));

    // 2. Données de démonstration (comptes de TEST uniquement)
    $db->beginTransaction();

    $users = [
        ['Jean Demandeur',  'demandeur@test.local',  'Demandeur123!',  'demandeur'],
        ['Marie Demandeur', 'demandeur2@test.local', 'Demandeur123!',  'demandeur'],
        ['Paul Technicien', 'technicien@test.local', 'Technicien123!', 'technicien'],
        ['Admin Principal', 'admin@test.local',      'Admin123!',      'admin'],
    ];

    $insertUser = $db->prepare(
        'INSERT OR IGNORE INTO users (nom, email, password, role)
         VALUES (:nom, :email, :password, :role)'
    );

    foreach ($users as [$nom, $email, $password, $role]) {
        $insertUser->execute([
            ':nom'      => $nom,
            ':email'    => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role'     => $role,
        ]);
    }

    $idOf = $db->prepare('SELECT id FROM users WHERE email = ?');
    $getId = function (string $email) use ($idOf): int {
        $idOf->execute([$email]);
        return (int) $idOf->fetchColumn();
    };

    $jean  = $getId('demandeur@test.local');
    $marie = $getId('demandeur2@test.local');
    $paul  = $getId('technicien@test.local');

    // Préférences par défaut pour chaque compte
    $db->exec('INSERT OR IGNORE INTO user_settings (user_id) SELECT id FROM users');

    // Demandes de démo : seulement si la table est vide (script rejouable)
    $hasRequests = (int) $db->query('SELECT COUNT(*) FROM requests')->fetchColumn() > 0;

    if (!$hasRequests) {
        // [demandeur, technicien, titre, description, catégorie, priorité, statut, âge en jours]
        $requests = [
            [$jean,  null, 'Ordinateur ne démarre plus',       'Mon ordinateur professionnel ne démarre plus.',          'Informatique', 'urgente', 'en_attente', 1],
            [$jean,  $paul, 'Problème de connexion Internet',  'La connexion Internet est très lente.',                  'Réseau',       'normale', 'en_cours',   5],
            [$jean,  $paul, 'Clavier défectueux',              'Plusieurs touches du clavier ne fonctionnent plus.',     'Matériel',     'normale', 'terminee',   12],
            [$jean,  null, 'Installation logiciel',            "Besoin d'installer un logiciel professionnel.",          'Logiciel',     'basse',   'en_attente', 3],
            [$marie, null, 'Imprimante bloquée',               "L'imprimante du 2e étage affiche une erreur de bourrage.", 'Matériel',   'normale', 'en_attente', 2],
            [$marie, $paul, 'Projecteur salle B12',            "Le projecteur ne s'allume plus.",                        'Matériel',     'urgente', 'en_cours',   8],
            [$marie, $paul, 'Accès VPN refusé',                'Impossible de me connecter au VPN depuis hier.',         'Réseau',       'urgente', 'terminee',   20],
            [$marie, $paul, 'Mise à jour du poste',            'Demande de mise à jour du système.',                     'Logiciel',     'basse',   'rejetee',    35],
            [$marie, null, 'Souris sans fil',                  'La souris se déconnecte toutes les minutes.',            'Matériel',     'basse',   'en_attente', 0],
            [$jean,  $paul, 'Écran qui scintille',             "L'écran scintille après quelques minutes.",              'Matériel',     'normale', 'terminee',   50],
        ];

        $insertRequest = $db->prepare(
            "INSERT INTO requests
                (user_id, technician_id, title, description, category, priority, status, created_at, updated_at)
             VALUES
                (?, ?, ?, ?, ?, ?, ?, datetime('now', ?), datetime('now', ?))"
        );
        $insertHistory = $db->prepare(
            "INSERT INTO request_history (request_id, user_id, old_status, new_status, action, created_at)
             VALUES (?, ?, ?, ?, ?, datetime('now', ?))"
        );

        foreach ($requests as [$owner, $tech, $title, $desc, $cat, $prio, $status, $days]) {
            $when = "-{$days} days";
            $insertRequest->execute([$owner, $tech, $title, $desc, $cat, $prio, $status, $when, $when]);
            $requestId = (int) $db->lastInsertId();

            // Historique cohérent avec le statut actuel
            $insertHistory->execute([$requestId, $owner, null, 'en_attente', 'creation', $when]);
            if ($status !== 'en_attente') {
                $newStatus = $status === 'rejetee' ? 'rejetee' : 'en_cours';
                $insertHistory->execute([$requestId, $paul, 'en_attente', $newStatus, 'changement_statut', $when]);
            }
            if ($status === 'terminee') {
                $insertHistory->execute([$requestId, $paul, 'en_cours', 'terminee', 'changement_statut', $when]);
            }
        }

        // Quelques commentaires
        $insertComment = $db->prepare('INSERT INTO comments (request_id, user_id, content) VALUES (?, ?, ?)');
        $insertComment->execute([2, $paul, "J'ai identifié le routeur défaillant, remplacement prévu demain."]);
        $insertComment->execute([2, $jean, 'Merci, tenez-moi informé.']);
        $insertComment->execute([6, $paul, 'Lampe du projecteur à remplacer, commande en cours.']);
    }

    $db->commit();

    $count = fn(string $table): int => (int) $db->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();

    echo "Base initialisée : {$dbPath}\n";
    echo sprintf(
        "  %d utilisateurs, %d demandes, %d commentaires, %d lignes d'historique\n",
        $count('users'), $count('requests'), $count('comments'), $count('request_history')
    );
    echo "\nComptes de démonstration (TEST uniquement) :\n";
    foreach ($users as [$nom, $email, $password, $role]) {
        echo sprintf("  %-11s %-24s %s\n", $role, $email, $password);
    }
} catch (Throwable $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Erreur d'initialisation : " . $e->getMessage() . "\n");
    exit(1);
}