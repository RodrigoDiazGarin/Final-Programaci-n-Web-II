<?php

require_once __DIR__ . '/connection.php';

$db = getDB();

/* ============================
   CREATE USERS TABLE
============================ */

$db->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'user',
    created_at TEXT NOT NULL
);
");

/* ============================
   CREATE ALBUMS TABLE
============================ */

$db->exec("
CREATE TABLE IF NOT EXISTS albums (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    release_date TEXT NOT NULL,
    cover_path TEXT NOT NULL
);
");

/* ============================
   INSERT DEFAULT ADMIN
============================ */

$adminEmail = "admin@admin.com";
$adminCheck = $db->querySingle("SELECT COUNT(*) FROM users WHERE email = '$adminEmail'");

if ($adminCheck == 0) {
    $password = password_hash("admin123", PASSWORD_DEFAULT);

    $stmt = $db->prepare("
        INSERT INTO users (name, email, password_hash, role, created_at)
        VALUES (:name, :email, :password_hash, 'admin', :created_at)
    ");

    $stmt->bindValue(':name', 'Administrator');
    $stmt->bindValue(':email', $adminEmail);
    $stmt->bindValue(':password_hash', $password);
    $stmt->bindValue(':created_at', date('Y-m-d H:i:s'));
    $stmt->execute();
}

/* ============================
   INSERT SAMPLE ALBUM
============================ */

$albumCheck = $db->querySingle("SELECT COUNT(*) FROM albums");

if ($albumCheck == 0) {
    $stmt = $db->prepare("
        INSERT INTO albums (title, release_date, cover_path)
        VALUES (:title, :release_date, :cover_path)
    ");

    $stmt->bindValue(':title', 'New Album');
    $stmt->bindValue(':release_date', '2025-03-01');
    $stmt->bindValue(':cover_path', 'uploads/albums/noctambulo.jpeg');
    $stmt->execute();
}

/* ============================
   INSERT EVENTS
============================ */

$db->exec("
    CREATE TABLE IF NOT EXISTS events (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        date TEXT NOT NULL,
        venue TEXT NOT NULL,
        city TEXT NOT NULL
    );
");

$db->exec("DELETE FROM events;"); // Limpia por si lo corrés dos veces

$eventos = [
    ['2025-01-15', 'Teatro Sur', 'Buenos Aires'],
    ['2025-02-03', 'Sala Music Box', 'Rosario'],
    ['2025-02-18', 'Club Groove', 'Cordoba'],
    ['2025-03-05', 'Centro Cultural Norte', 'Mendoza'],
    ['2025-03-22', 'Pub La Estación', 'La Plata'],
    ['2025-04-10', 'Anfiteatro del Sol', 'Villa Carlos Paz'],
    ['2025-04-28', 'Galpón 11', 'Rosario'],
    ['2025-05-14', 'Patio del Rock', 'Mar del Plata'],
    ['2025-05-30', 'Rock & Beer', 'Bahía Blanca'],
    ['2025-06-12', 'Hangar Music', 'Santa Fe'],
];

$stmt = $db->prepare("INSERT INTO events (date,venue,city) VALUES (:f,:l,:c)");

foreach ($eventos as $e) {
    $stmt->bindValue(':f', $e[0]);
    $stmt->bindValue(':l', $e[1]);
    $stmt->bindValue(':c', $e[2]);
    $stmt->execute();
}

echo "Seed executed successfully.";
