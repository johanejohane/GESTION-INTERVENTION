-- =====================================================================
-- Schéma SQLite : gestion des demandes d'intervention
-- Exécuté par : php database/init.php
-- =====================================================================

PRAGMA foreign_keys = ON;

-- ---------------------------------------------------------------------
-- Comptes
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    nom        TEXT NOT NULL UNIQUE COLLATE NOCASE
                   CHECK (length(trim(nom)) > 0),
    email      TEXT NOT NULL UNIQUE COLLATE NOCASE
                   CHECK (length(trim(email)) > 0),
    password   TEXT NOT NULL,                       -- hash password_hash(), jamais le clair
    role       TEXT NOT NULL DEFAULT 'demandeur'
                   CHECK (role IN ('demandeur', 'technicien', 'admin')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT                                 -- compte désactivé si non NULL
);

-- ---------------------------------------------------------------------
-- Demandes d'intervention
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS requests (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id       INTEGER NOT NULL,                 -- le demandeur
    technician_id INTEGER,                          -- technicien assigné (NULL = personne)
    title         TEXT NOT NULL CHECK (length(trim(title)) > 0),
    description   TEXT NOT NULL CHECK (length(trim(description)) > 0),
    category      TEXT NOT NULL CHECK (length(trim(category)) > 0),
    priority      TEXT NOT NULL DEFAULT 'normale'
                      CHECK (priority IN ('basse', 'normale', 'urgente')),
    status        TEXT NOT NULL DEFAULT 'en_attente'
                      CHECK (status IN ('en_attente', 'en_cours', 'terminee', 'rejetee')),
    created_at    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at    TEXT,                             -- suppression logique (corbeille)

    FOREIGN KEY (user_id)       REFERENCES users(id) ON DELETE RESTRICT,
    FOREIGN KEY (technician_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------------------
-- Commentaires (supprimés avec la demande en cas de suppression définitive)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS comments (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    request_id INTEGER NOT NULL,
    user_id    INTEGER NOT NULL,
    content    TEXT NOT NULL CHECK (length(trim(content)) > 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- Historique des statuts et actions importantes
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS request_history (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    request_id INTEGER NOT NULL,
    user_id    INTEGER NOT NULL,                    -- qui a fait l'action
    old_status TEXT,
    new_status TEXT,
    action     TEXT NOT NULL,                       -- ex : creation, prise_en_charge, annulation...
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE RESTRICT
);

-- ---------------------------------------------------------------------
-- Réinitialisation de mot de passe (le jeton n'est stocké que haché)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS password_resets (
    id         INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id    INTEGER NOT NULL,
    token_hash TEXT NOT NULL UNIQUE,
    expires_at TEXT NOT NULL,
    used_at    TEXT,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- Préférences utilisateur
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS user_settings (
    user_id               INTEGER PRIMARY KEY,
    language              TEXT NOT NULL DEFAULT 'fr' CHECK (language IN ('fr', 'en')),
    notifications_enabled INTEGER NOT NULL DEFAULT 1 CHECK (notifications_enabled IN (0, 1)),

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS login_attempts (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    email        TEXT NOT NULL COLLATE NOCASE,
    ip           TEXT NOT NULL,
    attempted_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- Index (clés étrangères + colonnes de filtre/tri)
-- ---------------------------------------------------------------------
CREATE INDEX IF NOT EXISTS idx_requests_user       ON requests(user_id);
CREATE INDEX IF NOT EXISTS idx_requests_technician ON requests(technician_id);
CREATE INDEX IF NOT EXISTS idx_requests_status     ON requests(status);
CREATE INDEX IF NOT EXISTS idx_requests_priority   ON requests(priority);
CREATE INDEX IF NOT EXISTS idx_requests_created    ON requests(created_at);
CREATE INDEX IF NOT EXISTS idx_requests_deleted    ON requests(deleted_at);
CREATE INDEX IF NOT EXISTS idx_comments_request    ON comments(request_id);
CREATE INDEX IF NOT EXISTS idx_history_request     ON request_history(request_id);
CREATE INDEX IF NOT EXISTS idx_resets_user         ON password_resets(user_id);