<h1>Delivery History</h1>
<?php $action = 'history'; require __DIR__ . '/_filters.php'; ?>
<p class="summary"><strong><?= count($rows) ?></strong> deliveries completed &middot; total value <strong><?= tk($total) ?></strong></p>
<?php $showActions = false; require __DIR__ . '/_table.php'; ?>
