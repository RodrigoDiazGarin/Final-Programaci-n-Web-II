<nav class="navbar navbar-expand-lg bg-black navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img src="assets/logo.jpeg" alt="Flamingo" height="50" class="me-2">
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php?view=home">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?view=about">Historia</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php?view=contact">Contacto</a>
                </li>

                <?php if (!empty($_SESSION["user"])): ?>

                    <?php if ($_SESSION["user"]["rol"] === "admin"): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?view=admin_albums">
                                Admin Álbumes
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?view=profile">
                            Perfil
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-danger" href="./actions/logout.php">
                            Logout (<?= $_SESSION["user"]["name"] ?>)
                        </a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?view=login">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?view=register">Registro</a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>