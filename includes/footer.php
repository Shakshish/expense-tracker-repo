<?php
require_once __DIR__ . '/../db.php';

// Detect if currently inside the admin directory
$inAdminFolder = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;

if (!$inAdminFolder) {
    // Normal site footer - Fetch dynamic footer values from DB
    try {
        $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
        $settings = $stmt->fetch();

        $linksStmt = $pdo->query("SELECT * FROM footer_links");
        $customLinks = $linksStmt->fetchAll();
    } catch (Exception $e) {
        $settings = [];
        $customLinks = [];
    }
}
?>

<footer>
    <?php if (!$inAdminFolder): ?>
        <!-- Public Pages Footer Links -->
        <div class="footer-links">
            <?php if (!empty($customLinks)): ?>
                <?php foreach ($customLinks as $link): ?>
                    <a href="<?= htmlspecialchars($link['link_url']) ?>"><?= htmlspecialchars($link['link_name']) ?></a>
                <?php endforeach; ?>
            <?php else: ?>
                <a href="index.php">Home</a>
                <a href="index.php#about">About</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Simple, Clean Copyright for Admin & Public -->
    <p><?= htmlspecialchars($settings['copyright_text'] ?? '© 2026 SmartExpense. All Rights Reserved.') ?></p>
    <p style="font-size: 0.85rem; color: var(--text-secondary); margin-top: 5px;">
        Designed & Developed with 💖 by <strong>Shakshi</strong>
    </p>
</footer>

<script src="<?= $inAdminFolder ? '../' : './' ?>js/script.js"></script>
</body>
</html>