<?php
session_start();
require_once "../types/user.php";

if (!isset($_SESSION["user"])) {
    header("Location: ../index.php?view=login&error=Please log in first");
    exit;
}

$userId    = $_SESSION["user"]["id"];
$newName   = trim($_POST["name"] ?? "");

// Basic validation
if ($newName === "") {
    header("Location: ../index.php?view=profile&error=Name cannot be empty");
    exit;
}

$userModel = new User();

// Update in DB
if ($userModel->updateName($userId, $newName)) {

    // Update session so UI reflects changes
    $_SESSION["user"]["name"] = $newName;

    header("Location: ../index.php?view=profile&ok=1");
    exit;
} else {

    header("Location: ../index.php?view=profile&error=Could not update name");
    exit;
}
