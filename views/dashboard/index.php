<h1>Welcome, <?= e($staff['name']) ?></h1>
<div class="stats">
  <div class="stat"><span id="st-pending"><?= $stats['Pending'] ?></span>Pending</div>
  <div class="stat"><span id="st-out"><?= $stats['Out for Delivery'] ?></span>Out for Delivery</div>
  <div class="stat"><span id="st-done"><?= $stats['Delivered'] ?></span>Delivered (all time)</div>
  <div class="stat"><span id="st-today"><?= $stats['today'] ?></span>Delivered today</div>
  <div class="stat"><span id="st-cod"><?= tk($stats['cod']) ?></span>Cash to collect</div>
</div>
<h2>Active deliveries</h2>
<?php $rows = $recent; require __DIR__ . '/../delivery/_table.php'; ?>
<p><a href="<?= url('c=delivery&a=assigned') ?>">View all assigned orders →</a></p>
