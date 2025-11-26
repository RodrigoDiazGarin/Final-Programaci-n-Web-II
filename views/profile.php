<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user = $_SESSION["user"] ?? false;

if (!$user) {
    // No debería pasar porque index ya lo valida, pero por seguridad:
    header("Location: index.php?view=login&error=Debes iniciar sesión");
    exit;
}

$editing = $_GET["edit"] ?? false;
?>

<div class="container mt-5" style="max-width: 600px;">

    <h1 class="mb-4 text-center">Mi Perfil</h1>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <!-- EMAIL (no editable) -->
            <div class="mb-3">
                <label class="form-label fw-bold">Email</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
            </div>

            <!-- NAME (editable solo si edit=1) -->
            <form action="../actions/process_update_profile.php" method="POST">

                <div class="mb-3">
                    <label class="form-label fw-bold">Nombre completo</label>
                    <input type="text"
                        name="name"
                        class="form-control"
                        value="<?= htmlspecialchars($user['name']) ?>"
                        <?= $editing ? '' : 'disabled' ?>>
                </div>

                <?php if ($editing): ?>
                    <!-- BOTÓN GUARDAR -->
                    <button class="btn btn-success w-100">Guardar cambios</button>
                <?php else: ?>
                    <!-- BOTÓN EDITAR -->
                    <a href="index.php?view=profile&edit=1"
                        class="btn btn-dark w-100">
                        Editar perfil
                    </a>
                <?php endif; ?>

            </form>

        </div>
    </div>

</div>