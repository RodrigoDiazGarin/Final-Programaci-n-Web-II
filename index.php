<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "db/connection.php";

// 1) Vista solicitada
$view = $_GET["view"] ?? 'home';
$error = $_GET["error"] ?? false;

// 2) Definir vistas por tipo
$protectedViews = ['welcome', 'profile', 'admin', 'admin_dashboard', 'albums'];
$blockedForLogged = ['login', 'register'];

// Si es una vista de admin
if (in_array($view, ['album_list', 'album_form'])) {
    $viewFile = "admin/{$view}.php";
} else {
    $viewFile = "views/{$view}.php";
}

// 3) Validar si existe la vista
$viewExists = file_exists($viewFile);

// 4) Si NO existe → mandar a home (o a un 404 real si querés)
if (!$viewExists) {
    $view = '404';
    $viewFile = "views/404.php";
}

// 5) REGLA A: Usuario logueado NO debe ver login/register
if (isset($_SESSION["user"]) && in_array($view, $blockedForLogged)) {
    header("Location: index.php?view=home");
    exit;
}

// 6) REGLA B: Usuario NO logueado quiere acceder a vistas protegidas
if (!isset($_SESSION["user"]) && in_array($view, $protectedViews)) {
    header("Location: index.php?view=login&error=Necesitas iniciar sesión");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flamingo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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