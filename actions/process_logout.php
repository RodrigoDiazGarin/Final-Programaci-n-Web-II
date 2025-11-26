<?php
// actions/process_logout.php

session_start();

// Borrar todos los datos de sesión
$_SESSION = [];

// Destruir la sesión actual
session_destroy();

// Redirigir al home
header("Location: ../index.php?view=home");
exit;
