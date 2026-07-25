<?php
require_once '../db.php';
require_once '../includes/auth.php';
checkAdminLogin();

if (isset($_GET['delete'])) {
    $uid = intval($_GET['delete']);
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
    $stmt->execute([$uid]);
    header("Location: users.php");
    exit();
}

$users = $pdo->query("SELECT * FROM users WHERE role='user' ORDER BY id DESC")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container">
    <h2>Users Management</h2>
    <div class="glass-card" style="margin-top: 20px;">
        <table style="width:100%;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= htmlspecialchars($u['full_name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= $u['created_at'] ?></td>
                        <td>
                            <a href="users.php?delete=<?= $u['id'] ?>" onclick="return confirm('Delete this user and all associated data?')" style="color:var(--accent-rose);">Delete User</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>