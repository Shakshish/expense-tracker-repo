<?php
require_once 'db.php';
require_once 'includes/auth.php';
checkUserLogin();

$userId = $_SESSION['user_id'];
$message = '';

// Handle New Transaction Modal Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_transaction') {
    $type     = $_POST['type'];
    $category = $_POST['category'];
    $amount   = floatval($_POST['amount']);
    $date     = $_POST['transaction_date'];
    $desc     = trim($_POST['description']);

    if ($amount > 0 && !empty($date)) {
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, category, amount, description, transaction_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $type, $category, $amount, $desc, $date]);
        $message = "Transaction added successfully!";
    }
}

// Calculate Metrics
$incomeStmt = $pdo->prepare("SELECT SUM(amount) AS total FROM transactions WHERE user_id = ? AND type = 'income'");
$incomeStmt->execute([$userId]);
$totalIncome = $incomeStmt->fetch()['total'] ?? 0.00;

$expenseStmt = $pdo->prepare("SELECT SUM(amount) AS total FROM transactions WHERE user_id = ? AND type = 'expense'");
$expenseStmt->execute([$userId]);
$totalExpense = $expenseStmt->fetch()['total'] ?? 0.00;

$currentBalance = $totalIncome - $totalExpense;

// Get 5 Recent Transactions
$recentStmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC, id DESC LIMIT 5");
$recentStmt->execute([$userId]);
$recentTransactions = $recentStmt->fetchAll();

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h2>
        <div style="display:flex; gap:10px;">
            <button onclick="openModal('income')" class="btn btn-success">+ Add Income</button>
            <button onclick="openModal('expense')" class="btn btn-primary">- Add Expense</button>
            <a href="export.php" class="btn btn-secondary">📥 Export CSV</a>
        </div>
    </div>

    <!-- Metrics Section -->
    <div class="metrics-grid">
        <div class="glass-card metric-card">
            <h3>Current Balance</h3>
            <div class="amount balance-text">₹<?= number_format($currentBalance, 2) ?></div>
        </div>
        <div class="glass-card metric-card">
            <h3>Total Income</h3>
            <div class="amount income-text">₹<?= number_format($totalIncome, 2) ?></div>
        </div>
        <div class="glass-card metric-card">
            <h3>Total Expenses</h3>
            <div class="amount expense-text">₹<?= number_format($totalExpense, 2) ?></div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="glass-card">
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <h3>Recent Transactions</h3>
            <a href="transactions.php" style="color: var(--primary-pink); text-decoration:none;">View All →</a>
        </div>
        
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($recentTransactions) > 0): ?>
                        <?php foreach($recentTransactions as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['transaction_date']) ?></td>
                                <td>
                                    <span style="text-transform: capitalize;" class="<?= $t['type'] === 'income' ? 'income-text' : 'expense-text' ?>">
                                        <?= $t['type'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($t['category']) ?></td>
                                <td><?= htmlspecialchars($t['description']) ?></td>
                                <td class="<?= $t['type'] === 'income' ? 'income-text' : 'expense-text' ?>">
                                    <?= $t['type'] === 'income' ? '+' : '-' ?> ₹<?= number_format($t['amount'], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No recent transactions found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div id="transactionModal" class="modal">
    <div class="glass-card modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h3 id="modal-title" style="margin-bottom: 20px;">Add Entry</h3>
        <form action="dashboard.php" method="POST">
            <input type="hidden" name="action" value="add_transaction">
            <input type="hidden" name="type" id="modal-type" value="income">
            
            <div class="form-group">
                <label>Category</label>
                <select name="category" id="modal-category" class="form-control" required></select>
            </div>
            <div class="form-group">
                <label>Amount (₹)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="transaction_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Description (Optional)</label>
                <input type="text" name="description" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Save Transaction</button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>