<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Absolute base URL fix (Hostinger & Localhost compatible)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://";
$baseUrl  = $protocol . $_SERVER['HTTP_HOST'] . '/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartExpense - Admin & Dashboard</title>
    <!-- Har jagah se bilkul sahi CSS path load hoga -->
    <link rel="stylesheet" href="<?= $baseUrl ?>css/style.css">
</head>
<body>