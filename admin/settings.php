<?php
require_once '../db.php';
require_once '../includes/auth.php';
checkAdminLogin();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPass = $_POST['new_password'];
    if (!empty($newPass)) {
        $hashed = password_hash($newPass, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $_SESSION['user_id']]);
        $message = "Admin password updated successfully!";
    }
}

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container" style="max-width: 500px;">
    <div class="glass-card">
        <h2>Admin Settings</h2>
        <?php if($message): ?><div style="color: var(--success-emerald); margin:10px 0;"><?= $message ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Change Password</label>
                <input type="password" name="new_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Update Password</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>