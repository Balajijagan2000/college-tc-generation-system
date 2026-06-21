<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if user session is not set
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Authorization check for administrators
function require_admin() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: generate.php?error=unauthorized");
        exit();
    }
}
?>
