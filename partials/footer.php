<?php
$footerSettings = isset($pdo) && function_exists('getAppSettings')
    ? getAppSettings($pdo)
    : ['app_name' => 'POS v.01', 'sidebar_store_name' => 'SUMBER BAROKAH'];
?>
<footer class="text-center py-3 mt-4 text-muted" style="font-size:13px">
  © <?= date('Y') ?> • <?= htmlspecialchars($footerSettings['app_name']) ?> — <strong><?= htmlspecialchars($footerSettings['sidebar_store_name']) ?></strong>
</footer>

</div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php include __DIR__ . '/ui_feedback.php'; ?>
</body>
</html>
