<?php
session_start();
require_once "../types/Album.php";

// Validar que sea admin
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
    header("Location: ../index.php?view=home&error=Access denied");
    exit;
}

// Validar ID por POST
$id = $_POST["id"] ?? null;
if (!$id) {
    header("Location: ../index.php?view=admin_albums&error=Missing album ID");
    exit;
}

// Traer album
$album = Album::getById((int)$id);
if (!$album) {
    header("Location: ../index.php?view=admin_albums&error=Album not found");
    exit;
}

// Eliminar archivo de cover si existe
$coverPath = $album->getCoverPath();
if ($coverPath && file_exists("../$coverPath")) {
    unlink("../$coverPath");
}

// Eliminar registro
$album->delete();

// Redirigir con ok
header("Location: ../index.php?view=admin_albums&ok=1");
exit;
