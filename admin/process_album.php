<?php
session_start();
require_once "../types/album.php";

if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin") {
    header("Location: ../index.php?view=home&error=Access denied");
    exit;
}

// Recoger campos
$id = $_POST['id'] ?? null;
$title = trim($_POST['title'] ?? '');
$release_date = trim($_POST['release_date'] ?? '');

// Validar
if (!$title || !$release_date) {
    header("Location: ../index.php?view=album_form&id={$id}&error=Missing fields");
    exit;
}

$album = new Album();
$coverPath = null;

// Subir archivo si hay uno nuevo
if (isset($_FILES['cover']) && $_FILES['cover']['tmp_name'] != '') {
    $uploadDir = __DIR__ . '/../uploads/albums/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('album_') . '.' . $ext;
    $dest = $uploadDir . $filename;

    if (!move_uploaded_file($_FILES['cover']['tmp_name'], $dest)) {
        header("Location: ../index.php?view=album_form&id={$id}&error=Error uploading cover");
        exit;
    }
    $coverPath = "uploads/albums/" . $filename;
}

// Guardar o actualizar
if ($id) {
    $success = $album->update((int)$id, $title, $release_date, $coverPath);
} else {
    $success = $album->save(null, $title, $release_date, $coverPath);
}

if ($success) {
    header("Location: ../index.php?view=album_form&id={$id}&ok=1");
} else {
    header("Location: ../index.php?view=album_form&id={$id}&error=Could not save album");
}
exit;
