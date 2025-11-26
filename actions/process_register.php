<?php
// actions/process_register.php
session_start();

// Ajustá la ruta si tu proyecto las tiene diferente
require_once __DIR__ . "/../types/User.php";

// Recoger y sanitizar
$name  = trim($_POST['nombre']  ?? '');
$email = trim($_POST['email']   ?? '');
$pass  = trim($_POST['pass']    ?? '');
$role  = 'user';

// Validaciones básicas
if ($name === '' || $email === '' || $pass === '') {
    header("Location: ../index.php?view=register&error=Completa todos los campos");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../index.php?view=register&error=Email inválido");
    exit;
}

if (strlen($pass) < 6) {
    header("Location: ../index.php?view=register&error=La contraseña debe tener al menos 6 caracteres");
    exit;
}

try {
    $u = new User();

    // Verificar email existente
    $exists = $u->getByEmail($email);
    if ($exists) {
        header("Location: ../index.php?view=register&error=El email ya está registrado");
        exit;
    }

    // Crear usuario (método create definido en types/User.php)
    $created = $u->create($name, $email, $pass, $role);

    if ($created) {
        header("Location: ../index.php?view=login&ok=1");
        exit;
    } else {
        header("Location: ../index.php?view=register&error=No se pudo crear el usuario");
        exit;
    }
} catch (Exception $e) {
    // opcional: loggear $e->getMessage()
    header("Location: ../index.php?view=register&error=Error interno");
    exit;
}
