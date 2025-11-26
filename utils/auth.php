<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function verify($rol = 1) {
    $path = dirname($_SERVER["SCRIPT_NAME"]);
    if (
        !isset($_SESSION["usuario"]) ||
        $_SESSION["usuario"]["rol"] != $rol
    ) {
        header("Location: $path/index.php?view=404");
        exit;
    }
}
