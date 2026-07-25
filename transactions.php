<?php
require_once 'db.php';
require_once 'includes/auth.php';
checkUserLogin();

$userId = $_SESSION['user_id'];

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $deleteId = intval($_GET['delete_id']);
    $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$deleteId, $userId]);
    header("Location: transactions.php");
    exit();
}

// Search and Filter Handling
$searchDate = $_GET['date'] ?? '';
$filterType = $_GET['type'] ?? '';
$filterCategory = $_GET['category'] ?? '';

$query = "SELECT * FROM transactions WHERE user_id = :user_id";
$params = [':user_id' => $userId];

if (!empty($searchDate)) {
    $query .= " AND transaction_date = :date";
    $params[':date'] = $searchDate;
}
if (!empty($filterType)) {
    $query .= " AND type = :type";
    $params[':type'] = $filterType;
}
if (!empty($filterCategory)) {
    $query .= " AND category = :category";
    $params[':category'] = $filterCategory;
}

$query .= " ORDER BY transaction_date DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container">
    <h2>All Transactions</h2>

    <!-- Search/Filter Controls -->
    <form method="GET" class="glass-card" style="margin: 20px 0; display:flex; gap:15px; flex-wrap:wrap;">
        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.85rem;">Date</label>
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($searchDate) ?>">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.85rem;">Type</label>
            <select name="type" class="form-control">
                <option value="">All Types</option>
                <option value="income" <?= $filterType==='income'?'selected':'' ?>>Income</option>
                <option value="expense" <?= $filterType==='expense'?'selected':'' ?>>Expense</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.85rem;">Category</label>
            <input type="text" name="category" placeholder="e.g. Food" class="form-control" value="<?= htmlspecialchars($filterCategory) ?>">
        </div>
        <div style="display:flex; align-items:flex-end; gap:10px;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="transactions.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <!-- Table -->
    <div class="glass-card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($transactions) > 0): ?>
                        <?php foreach($transactions as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['transaction_date']) ?></td>
                                <td><span class="<?= $t['type'] === 'income' ? 'income-text' : 'expense-text' ?>"><?= ucfirst($t['type']) ?></span></td>
                                <td><?= htmlspecialchars($t['category']) ?></td>
                                <td><?= htmlspecialchars($t['description']) ?></td>
                                <td>₹<?= number_format($t['amount'], 2) ?></td>
                                <td>
                                    <a href="transactions.php?delete_id=<?= $t['id'] ?>" onclick="return confirm('Delete this entry?')" style="color: var(--accent-rose); text-decoration:none;">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center;">No matching transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>