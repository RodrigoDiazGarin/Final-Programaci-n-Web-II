<?php
require_once __DIR__ . '/../db/connection.php';

$db = getDB();

// Validar campos
if (empty($_POST['nombre']) || empty($_POST['fecha_lanzamiento']) || !isset($_FILES['tapa'])) {
    die("Faltan datos.");
}

// Carpeta destino (desde este archivo)
$uploadDir = __DIR__ . '/../uploads/albumes/';

// Crear carpeta si no existe
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Procesar archivo
$tapa = $_FILES['tapa'];
$ext = pathinfo($tapa['name'], PATHINFO_EXTENSION);

// Nombre único
$filename = uniqid('album_') . '.' . $ext;
$destino = $uploadDir . $filename;

// Mover la imagen
if (!move_uploaded_file($tapa['tmp_name'], $destino)) {
    die("Error subiendo la imagen.");
}

// Guardar ruta en DB (sin ../../)
$rutaDB = "uploads/albumes/" . $filename;

$stmt = $db->prepare("
    INSERT INTO albumes (nombre, fecha_lanzamiento, tapa_path)
    VALUES (:nombre, :fecha_lanzamiento, :tapa_path)
");

$stmt->bindValue(':nombre', $_POST['nombre']);
$stmt->bindValue(':fecha_lanzamiento', $_POST['fecha_lanzamiento']);
$stmt->bindValue(':tapa_path', $rutaDB);

$stmt->execute();

// Volver al formulario
header("Location: new_album.php?ok=1");
exit;
