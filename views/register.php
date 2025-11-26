<?php
// views/register.php
$error = $_GET["error"] ?? false;
$ok    = $_GET["ok"] ?? false;
?>

<div class="container mt-5" style="max-width: 500px;">

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($ok): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Cuenta creada correctamente. Ahora podés iniciar sesión.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h1 class="mb-4 text-center">Crear Cuenta</h1>

    <form action="actions/process_register.php" method="POST" class="border p-4 rounded bg-light shadow-sm">

        <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control" required value="<?= isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : '' ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="pass" class="form-control" required>
            <div class="form-text">Mínimo 6 caracteres.</div>
        </div>

        <button class="btn btn-dark w-100">Registrarme</button>

        <div class="text-center mt-3">
            <a href="index.php?view=login">¿Ya tenés cuenta? Iniciar sesión</a>
        </div>
    </form>
</div>