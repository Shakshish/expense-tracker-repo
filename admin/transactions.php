<?php
require_once '../db.php';
require_once '../includes/auth.php';
checkAdminLogin();

// Delete Transaction
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
    $stmt->execute([$deleteId]);
    header("Location: transactions.php");
    exit();
}

// Fetch all system transactions with User Names
$query = "SELECT t.*, u.full_name, u.email 
          FROM transactions t 
          JOIN users u ON t.user_id = u.id 
          ORDER BY t.transaction_date DESC";
$transactions = $pdo->query($query)->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container">
    <div style="margin-bottom: 20px;">
        <span class="shakshi-tag">👑 Admin Console</span>
        <h2 style="color: var(--primary-pink);">All Platform Transactions</h2>
        <p style="color: var(--text-secondary); font-size:0.9rem;">View and manage financial logs submitted by all users.</p>
    </div>

    <div style="margin-bottom: 15px;">
        <a href="dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>

    <div class="glass-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($transactions) > 0): ?>
                        <?php foreach ($transactions as $t): ?>
                            <tr>
                                <td>#<?= $t['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($t['full_name']) ?></strong><br>
                                    <small style="color:var(--text-secondary);"><?= htmlspecialchars($t['email']) ?></small>
                                </td>
                                <td>
                                    <span class="<?= $t['type'] === 'income' ? 'income-text' : 'expense-text' ?>" style="font-weight:600;">
                                        <?= ucfirst($t['type']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($t['category']) ?></td>
                                <td class="<?= $t['type'] === 'income' ? 'income-text' : 'expense-text' ?>">
                                    ₹<?= number_format($t['amount'], 2) ?>
                                </td>
                                <td><?= htmlspecialchars($t['transaction_date']) ?></td>
                                <td><?= htmlspecialchars($t['description'] ?: '—') ?></td>
                                <td>
                                    <a href="transactions.php?delete_id=<?= $t['id'] ?>" 
                                       onclick="return confirm('Are you sure you want to delete this transaction record?')" 
                                       style="color: var(--accent-rose); font-weight: 500; text-decoration: none;">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="8" style="text-align:center;">No transactions logged in the system yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>