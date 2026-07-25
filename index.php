<?php
require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container">
    <section style="text-align: center; padding: 60px 20px;" class="glass-card">
        <h1 style="font-size: 2.8rem; margin-bottom: 15px; color: var(--primary-pink);">
            Welcome to Shakshi's Smart Expense Tracker
        </h1>
        <p style="font-size: 1.2rem; color: var(--text-secondary); max-width: 650px; margin: 0 auto 30px;">
            Track your income, manage your expenses, and take control of your finances with ease.
        </p>
        <div style="display: flex; gap: 15px; justify-content: center;">
            <a href="register.php" class="btn btn-primary">Get Started Free</a>
            <a href="login.php" class="btn btn-secondary">Login to Account</a>
        </div>
    </section>

    <section style="margin-top: 50px;" id="about">
        <h2 style="text-align: center; margin-bottom: 30px;">Why SmartExpense?</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            <div class="glass-card">
                <h3>💖 Clean & Intuitive</h3>
                <p style="color: var(--text-secondary); margin-top: 10px;">Designed with a modern, glassmorphism theme that makes logging expenses fun and effortless.</p>
            </div>
            <div class="glass-card">
                <h3>📊 Real-time Balance</h3>
                <p style="color: var(--text-secondary); margin-top: 10px;">Get an immediate view of your income, total spending, and current cash reserve.</p>
            </div>
            <div class="glass-card">
                <h3>📂 Export Data</h3>
                <p style="color: var(--text-secondary); margin-top: 10px;">Download your transaction reports directly to CSV for quick assignment reviews.</p>
            </div>
        </div>
    </section>
</div>

<?php require_once 'includes/footer.php'; ?>