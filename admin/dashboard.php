<?php
require_once '../db.php';
require_once '../includes/auth.php';
checkAdminLogin();

// Metrics calculation
$totalUsers        = $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalTransactions = $pdo->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
$totalIncome       = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='income'")->fetchColumn() ?? 0;
$totalExpense      = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='expense'")->fetchColumn() ?? 0;

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container">
    <div style="margin-bottom: 25px;">
        <span class="shakshi-tag">✨ Designed & Developed by Shakshi</span>
        <h1 style="color: var(--primary-pink); font-size: 2rem;">Admin Control Center</h1>
        <p style="color: var(--text-secondary); font-size: 0.95rem;">Manage users, platform entries, and custom footer links effortlessly.</p>
    </div>

    <!-- Quick Navigation Pills -->
    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 25px;">
        <a href="users.php" class="btn btn-primary">👥 Manage Users</a>
        <a href="transactions.php" class="btn btn-secondary">💳 All Transactions</a>
        <a href="footer.php" class="btn btn-secondary">🔗 Dynamic Footer Links</a>
        <a href="settings.php" class="btn btn-secondary">⚙️ Admin Settings</a>
    </div>

    <!-- Metrics Cards -->
    <div class="metrics-grid">
        <div class="glass-card metric-card">
            <h3>Registered Users</h3>
            <div class="amount balance-text"><?= $totalUsers ?></div>
        </div>
        <div class="glass-card metric-card">
            <h3>Total Entries</h3>
            <div class="amount balance-text"><?= $totalTransactions ?></div>
        </div>
        <div class="glass-card metric-card">
            <h3>Total System Income</h3>
            <div class="amount income-text">₹<?= number_format($totalIncome, 2) ?></div>
        </div>
        <div class="glass-card metric-card">
            <h3>Total System Expenses</h3>
            <div class="amount expense-text">₹<?= number_format($totalExpense, 2) ?></div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>