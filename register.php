<?php
require_once 'db.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (empty($fullName) || empty($email) || empty($password)) {
        $error = "Please fill in all required fields.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check existing user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Email address is already registered.";
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $insert = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'user')");
            if ($insert->execute([$fullName, $email, $hashed])) {
                $success = "Registration successful! <a href='login.php'>Click here to Login</a>";
            } else {
                $error = "An error occurred during registration.";
            }
        }
    }
}
?>

<div class="container" style="max-width: 480px;">
    <div class="glass-card">
        <h2 style="text-align: center; margin-bottom: 20px;">Create Account</h2>
        <?php if($error): ?><div style="color: var(--accent-rose); margin-bottom: 15px; text-align:center;"><?= $error ?></div><?php endif; ?>
        <?php if($success): ?><div style="color: var(--success-emerald); margin-bottom: 15px; text-align:center;"><?= $success ?></div><?php endif; ?>
        
        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
        </form>
        <p style="text-align: center; margin-top: 15px; color: var(--text-secondary);">
            Already have an account? <a href="login.php" style="color: var(--primary-pink);">Login</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>