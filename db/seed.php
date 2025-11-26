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
    $stmt->bindValue(':cover_path', 'uploads/albums/sample.jpg');
    $stmt->execute();
}

echo "Seed executed successfully.";
