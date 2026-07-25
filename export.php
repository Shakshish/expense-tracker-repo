<?php
require_once 'db.php';
require_once 'includes/auth.php';
checkUserLogin();

$userId = $_SESSION['user_id'];

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=SmartExpense_Report_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['ID', 'Date', 'Type', 'Category', 'Description', 'Amount (INR)']);

$stmt = $pdo->prepare("SELECT id, transaction_date, type, category, description, amount FROM transactions WHERE user_id = ? ORDER BY transaction_date DESC");
$stmt->execute([$userId]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
exit();
?>