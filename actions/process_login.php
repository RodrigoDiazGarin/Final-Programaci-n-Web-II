<?php
session_start();

require_once "class/Usuario.php";

$user = trim($_POST["username"] ?? "");
$pass = trim($_POST["pass"] ?? "");

try {
    $usuario = (new Usuario())->obtenerUsuarioByUsername($user);

    if ($usuario && $usuario->getPass() == $pass) {

        $_SESSION["usuario"] = [
            "username" => $usuario->getUsername(),
            "nombre"   => $usuario->getNombre(),
            "rol"      => $usuario->getRol()
        ];

        header("Location: index.php?view=home");
        exit;
    } else {
        header("Location: index.php?view=login&error=Credenciales inválidas");
        exit;
    }
} catch (Exception $e) {
    header("Location: index.php?view=login&error=Error en el servidor");
    exit;
}
