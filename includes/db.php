<?php
define('DB_PATH', __DIR__ . '/../data/registre.db');

function getDB(): PDO {
    $dir = dirname(DB_PATH);
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    $db = new PDO('sqlite:' . DB_PATH);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA journal_mode=WAL');

    $db->exec("
        CREATE TABLE IF NOT EXISTS users (
            id        INTEGER PRIMARY KEY AUTOINCREMENT,
            nom       TEXT NOT NULL,
            username  TEXT NOT NULL UNIQUE,
            password  TEXT NOT NULL,
            role      TEXT NOT NULL DEFAULT 'accueil', -- 'admin' | 'accueil'
            created_at TEXT DEFAULT (datetime('now','localtime'))
        );

        CREATE TABLE IF NOT EXISTS passages (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            nom        TEXT NOT NULL,
            telephone  TEXT,
            motif      TEXT,
            type_pers  TEXT NOT NULL DEFAULT 'visiteur', -- 'employe' | 'visiteur'
            entree     TEXT NOT NULL DEFAULT (datetime('now','localtime')),
            sortie     TEXT,
            duree_min  INTEGER,
            agent_id   INTEGER,
            FOREIGN KEY(agent_id) REFERENCES users(id)
        );
    ");

    // Seed default users if none exist
    $count = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($count == 0) {
        $stmt = $db->prepare("INSERT INTO users (nom, username, password, role) VALUES (?,?,?,?)");
        $stmt->execute(['Super Administrateur', 'admin',   password_hash('admin123',   PASSWORD_DEFAULT), 'admin']);
        $stmt->execute(['Agent Accueil',        'accueil', password_hash('accueil123', PASSWORD_DEFAULT), 'accueil']);
    }

    return $db;
}
