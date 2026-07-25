<?php
require_once 'db.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<div class="container" style="max-width: 440px;">
    <div class="glass-card">
        <h2 style="text-align: center; margin-bottom: 20px;">User & Admin Login</h2>
        <?php if($error): ?><div style="color: var(--accent-rose); margin-bottom: 15px; text-align:center;"><?= $error ?></div><?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 15px; color: var(--text-secondary);">
            Don't have an account? <a href="register.php" style="color: var(--primary-pink);">Register</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>