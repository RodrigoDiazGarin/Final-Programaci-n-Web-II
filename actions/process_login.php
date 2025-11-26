<?php
session_start();
require_once "../types/user.php";

$email = trim($_POST["email"] ?? "");
$pass  = trim($_POST["pass"] ?? "");

// Validación
if ($email === "" || $pass === "") {
    header("Location: ../index.php?view=login&error=Completa todos los campos");
    exit;
}

try {
    $user = (new User())->getByEmail($email);

    // Usuario NO existe
    if (!$user) {
        header("Location: ../index.php?view=login&error=Email no registrado");
        exit;
    }

    // Contraseña incorrecta
    if (!password_verify($pass, $user->getPasswordHash())) {
        header("Location: ../index.php?view=login&error=Contraseña incorrecta");
        exit;
    }

    // LOGIN OK
    $_SESSION["user"] = [
        "id"    => $user->getId(),
        "name"  => $user->getName(),
        "email" => $user->getEmail(),
        "role"  => $user->getRole()
    ];

    header("Location: ../index.php?view=home");
    exit;
} catch (Exception $e) {
    header("Location: ../index.php?view=login&error=Error interno");
    exit;
}
