<?php
session_start();
require_once "../types/album.php";

// Validar que sea admin
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
    header("Location: ../index.php?view=home&error=Access denied");
    exit;
}

$id = $_GET["id"] ?? null;
if (!$id) {
    header("Location: ../index.php?view=admin_albums&error=Missing album ID");
    exit;
}

$albumModel = new Album();
$album = $albumModel->getById((int)$id);

if (!$album) {
    header("Location: ../index.php?view=admin_albums&error=Album not found");
    exit;
}

// Si tiene cover, opcional: eliminar archivo físico
$coverPath = $album->getCoverPath();
if ($coverPath && file_exists("../$coverPath")) {
    unlink("../$coverPath");
}

// Eliminar registro
$albumModel->delete((int)$id);

header("Location: ../index.php?view=admin_albums&ok=1");
exit;
