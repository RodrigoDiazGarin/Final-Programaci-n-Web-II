<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$usuario = $_SESSION["user"] ?? false;

// Vista actual
$view = $_GET["view"] ?? 'home';

// Archivo base
$base = "index.php";
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-black mb-4">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand" href="<?= $base ?>?view=home">
            <img src="assets/logo.jpeg" alt="Flamingo" height="50" class="me-2">
        </a>

        <!-- BOTÓN RESPONSIVE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- CONTENIDO -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- LINKS PRINCIPALES -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link <?= ($view === 'home') ? 'active' : '' ?>"
                        href="<?= $base ?>?view=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($view === 'about') ? 'active' : '' ?>"
                        href="<?= $base ?>?view=about">Sobre Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($view === 'contact') ? 'active' : '' ?>"
                        href="<?= $base ?>?view=contact">Contacto</a>
                </li>
                <?php if ($usuario && $usuario["role"] === "admin"): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= ($view === 'album_list') ? 'active' : '' ?>"
                            href="<?= $base ?>?view=album_list">Admin Albums</a>
                    </li>
                <?php endif; ?>

            </ul>

            <!-- DERECHA: LOGIN O PERFIL -->
            <ul class="navbar-nav">

                <?php if (!$usuario): ?>
                    <!-- BOTÓN LOGIN -->
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="<?= $base ?>?view=login">
                            Iniciar Sesión
                        </a>
                    </li>

                <?php else: ?>
                    <!-- PERFIL / AVATAR -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                            href="#" id="perfilDropdown" role="button" data-bs-toggle="dropdown">

                            <!-- AVATAR SVG BOOTSTRAP -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"
                                fill="currentColor" class="bi bi-person-circle me-2"
                                viewBox="0 0 16 16">
                                <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                                <path fill-rule="evenodd"
                                    d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 
                                      0-5.468 11.37c.69-1.195 1.904-2.01 
                                      3.356-2.01h4.224c1.452 0 2.666.815 
                                      3.356 2.01A7 7 0 0 0 8 1" />
                            </svg>

                            <?= htmlspecialchars($usuario["name"]) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= $base ?>?view=profile">Mi Perfil</a></li>
                            <li><a class="dropdown-item text-danger" href="actions/process_logout.php">Cerrar Sesión</a></li>
                        </ul>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>