<?php
$error = $_GET["error"] ?? false;
?>

<div class="container mt-5" style="max-width: 500px;">

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <h1 class="mb-4 text-center">Crear Cuenta</h1>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="actions/process_register.php" method="POST" class="border p-4 rounded bg-light shadow-sm">

        <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="pass" class="form-control" required>
        </div>

        <button class="btn btn-dark w-100">Registrarme</button>

        <div class="text-center mt-3">
            <a href="index.php?view=login">¿Ya tenés cuenta? Iniciar sesión</a>
        </div>
    </form>
</div>