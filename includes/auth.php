<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if regular user is logged in
function checkUserLogin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
        header("Location: login.php");
        exit();
    }
}

// Check if admin is logged in
function checkAdminLogin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: login.php");
        exit();
    }
}
?>