<?php
session_start();
require_once "../class/Usuario.php";

// Sanitizar inputs
$username = trim($_POST["username"] ?? "");
$pass     = trim($_POST["pass"] ?? "");
$nombre   = trim($_POST["nombre"] ?? "");
$rol      = 1; // Por defecto usuario normal

// Validaciones básicas
if ($username === "" || $pass === "" || $nombre === "") {
    header("Location: ../index.php?view=register&error=Completa todos los campos");
    exit;
}

$usuarioModel = new Usuario();

// Verificar si ya existe
$existingUser = $usuarioModel->obtenerUsuarioByUsername($username);

if ($existingUser) {
    header("Location: ../index.php?view=register&error=El usuario ya existe");
    exit;
}

// Crear el usuario
$newUser = new Usuario();
$newUser->setUsername($username);
$newUser->setPass(password_hash($pass, PASSWORD_DEFAULT));  // HASH REAL
$newUser->setPerfil($nombre);
$newUser->setRol($rol);

if ($newUser->guardar()) {
    header("Location: ../index.php?view=login&ok=1");
} else {
    header("Location: ../index.php?view=register&error=No se pudo crear el usuario");
}
exit;
