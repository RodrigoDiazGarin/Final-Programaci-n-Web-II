<?php

require_once __DIR__ . '/connection.php';

$db = getDB();

/* ============================
   CREAR TABLA USUARIOS
============================ */

$db->exec("
CREATE TABLE IF NOT EXISTS usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    rol TEXT NOT NULL DEFAULT 'user',
    created_at TEXT NOT NULL
);
");

/* ============================
   CREAR TABLA ALBUMES
============================ */

$db->exec("
CREATE TABLE IF NOT EXISTS albumes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    fecha_lanzamiento TEXT NOT NULL,
    tapa_path TEXT NOT NULL
);
");

/* ============================
   INSERTAR ADMIN POR DEFECTO
============================ */

$adminEmail = "admin@admin.com";
$adminCheck = $db->querySingle("SELECT COUNT(*) FROM usuarios WHERE email = '$adminEmail'");

if ($adminCheck == 0) {
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    $stmt = $db->prepare("
        INSERT INTO usuarios (nombre, email, password_hash, rol, created_at)
        VALUES (:nombre, :email, :password_hash, 'admin', :created_at)
    ");
    $stmt->bindValue(':nombre', 'Administrador');
    $stmt->bindValue(':email', $adminEmail);
    $stmt->bindValue(':password_hash', $password);
    $stmt->bindValue(':created_at', date('Y-m-d H:i:s'));
    $stmt->execute();
}

/* ============================
   INSERTAR ÁLBUM EJEMPLO
============================ */

$albumCheck = $db->querySingle("SELECT COUNT(*) FROM albumes");

if ($albumCheck == 0) {
    $stmt = $db->prepare("
        INSERT INTO albumes (nombre, fecha_lanzamiento, tapa_path)
        VALUES (:nombre, :fecha_lanzamiento, :tapa_path)
    ");
    $stmt->bindValue(':nombre', 'Nuestro Nuevo Disco');
    $stmt->bindValue(':fecha_lanzamiento', '2025-03-01');
    $stmt->bindValue(':tapa_path', 'uploads/albumes/tapa.jpg');
    $stmt->execute();
}

echo "Seed ejecutado correctamente.";
