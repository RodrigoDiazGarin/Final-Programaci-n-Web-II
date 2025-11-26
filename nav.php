<?php
$usuario = $_SESSION["usuario"] ?? false;
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-black mb-4">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand" href="index.php">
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
                    <a class="nav-link <?= ($view === 'home') ? 'active' : '' ?>" href="index.php?view=home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($view === 'about') ? 'active' : '' ?>" href="index.php?view=about">Sobre Nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($view === 'contact') ? 'active' : '' ?>" href="index.php?view=contact">Contacto</a>
                </li>
            </ul>

            <!-- DERECHA – LOGIN / PERFIL -->
            <ul class="navbar-nav">

                <?php if (!$usuario): ?>
                    <!-- BOTÓN LOGIN A LA DERECHA -->
                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="index.php?view=login">Iniciar Sesión</a>
                    </li>
                <?php else: ?>
                    <!-- PERFIL / AVATAR -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center"
                            href="#" id="perfilDropdown" role="button" data-bs-toggle="dropdown">

                            <!-- Avatar (si tuvieras foto) -->
                            <img src="assets/avatar.png" width="32" height="32"
                                class="rounded-circle me-2">

                            <?= htmlspecialchars($usuario["nombre"]) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?view=perfil">Mi Perfil</a></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Cerrar Sesión</a></li>
                        </ul>
                    </li>
                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>