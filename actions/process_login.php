<?php
session_start();
require_once "../types/user.php";

$user = trim($_POST["username"] ?? "");
$pass = trim($_POST["pass"] ?? "");

// Si faltan datos: error
if ($user === "" || $pass === "") {
    header("Location: index.php?view=login&error=Completa todos los campos");
    exit;
}

try {
    $usuario = (new Usuario())->obtenerUsuarioByUsername($user);

    // Usuario NO existe
    if (!$usuario) {
        header("Location: index.php?view=login&error=Usuario inexistente");
        exit;
    }

    // Contraseña incorrecta
    if (!password_verify($pass, $usuario->getPass())) {
        header("Location: index.php?view=login&error=Contraseña incorrecta");
        exit;
    }

    // LOGIN CORRECTO
    $_SESSION["usuario"] = [
        "id"       => $usuario->getId(),
        "username" => $usuario->getUsername(),
        "nombre"   => $usuario->getNombre(),
        "rol"      => $usuario->getRol()
    ];

    header("Location: index.php?view=home");
    exit;
} catch (Exception $e) {

    header("Location: index.php?view=login&error=Error interno");
    exit;
}
