<?php
require_once '../db.php';
require_once '../includes/auth.php';
checkAdminLogin();

// Add Link
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_link'])) {
    $name = trim($_POST['link_name']);
    $url  = trim($_POST['link_url']);
    if ($name && $url) {
        $stmt = $pdo->prepare("INSERT INTO footer_links (link_name, link_url) VALUES (?, ?)");
        $stmt->execute([$name, $url]);
    }
}

// Delete Link
if (isset($_GET['del_link'])) {
    $lid = intval($_GET['del_link']);
    $pdo->prepare("DELETE FROM footer_links WHERE id = ?")->execute([$lid]);
    header("Location: footer.php");
    exit();
}

$links = $pdo->query("SELECT * FROM footer_links")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/navbar.php';
?>

<div class="container">
    <h2>Footer Link Management</h2>

    <div class="glass-card" style="margin: 20px 0;">
        <h3>Add Custom Footer Link</h3>
        <form method="POST" style="display:flex; gap:10px; margin-top:15px;">
            <input type="text" name="link_name" placeholder="Link Name" class="form-control" required>
            <input type="text" name="link_url" placeholder="URL (e.g. contact.php)" class="form-control" required>
            <button type="submit" name="add_link" class="btn btn-primary">Add</button>
        </form>
    </div>

    <div class="glass-card">
        <h3>Current Dynamic Links</h3>
        <table>
            <thead>
                <tr>
                    <th>Label</th>
                    <th>URL</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($links as $l): ?>
                    <tr>
                        <td><?= htmlspecialchars($l['link_name']) ?></td>
                        <td><?= htmlspecialchars($l['link_url']) ?></td>
                        <td><a href="footer.php?del_link=<?= $l['id'] ?>" style="color:var(--accent-rose);">Delete</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>