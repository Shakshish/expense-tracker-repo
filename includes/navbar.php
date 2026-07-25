<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION['user_id']);
$role       = $_SESSION['role'] ?? 'guest';

// Detect if we are currently inside the admin directory
$inAdmin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$base    = $inAdmin ? '../' : './';
$adminBase = $inAdmin ? './' : 'admin/';
?>

<nav class="navbar">
    <a href="<?= $base ?>index.php" class="logo">🌸 SmartExpense <span style="font-size:0.75rem; font-weight:400; opacity:0.8;">by Shakshi</span></a>
    
    <ul class="nav-links">
        <li><a href="<?= $base ?>index.php">Home</a></li>
        
        <?php if ($isLoggedIn): ?>
            <?php if ($role === 'user'): ?>
                <li><a href="<?= $base ?>dashboard.php">Dashboard</a></li>
                <li><a href="<?= $base ?>transactions.php">Transactions</a></li>
            <?php else: ?>
                <li><a href="<?= $adminBase ?>dashboard.php">Admin Panel</a></li>
            <?php endif; ?>
            <li><a href="<?= $base ?>logout.php" class="btn btn-secondary">Logout</a></li>
        <?php else: ?>
            <li><a href="<?= $base ?>login.php">Login</a></li>
            <li><a href="<?= $base ?>register.php" class="btn btn-primary">Register</a></li>
        <?php endif; ?>
        
        <li><button id="theme-toggle" class="btn btn-secondary" style="border-radius:50%; width:38px; height:38px; padding:0; display:inline-flex; align-items:center; justify-content:center;">🌙</button></li>
    </ul>
</nav>