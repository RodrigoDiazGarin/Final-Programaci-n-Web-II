<?php
// Siempre iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db/connection.php";

// Variables
$view  = $_GET["view"] ?? 'home';
$error = $_GET["error"] ?? false;

// Si el usuario está logueado NO puede ver login o register
if (isset($_SESSION["usuario"]) && ($view === 'login' || $view === 'register')) {
    header("Location: index.php?view=home");
    exit;
}

// Si NO está logueado y quiere entrar a la pantalla protegida "bienvenida" o "perfil"
if (!isset($_SESSION["usuario"]) && ($view === 'bienvenida' || $view === 'perfil')) {
    header("Location: index.php?view=login&error=Necesitas iniciar sesión");
    exit;
}

// Validar vista
$viewFile = "views/$view.php";
if (!file_exists($viewFile)) {
    $viewFile = "views/404.php";
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flamingo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <?php include "nav.php"; ?>

    <main class="flex-grow-1">
        <div class="container py-4">

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php include $viewFile; ?>
        </div>
    </main>

    <?php include "footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>