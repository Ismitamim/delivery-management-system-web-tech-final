<p><a href="<?= url('c=delivery&a=assigned') ?>">← Back to assigned orders</a></p>
<h1>Order #<?= $d['order_id'] ?> <span class="status-cell"><?= badge($d['status']) ?></span></h1>
<div class="grid2">
  <section class="card">
    <h2>Customer</h2>
    <p><strong><?= e($d['customer_name']) ?></strong></p>
    <p>📞 <a href="tel:<?= e($d['customer_phone']) ?>"><?= e($d['customer_phone']) ?></a></p>
    <p>📍 <?= e($d['delivery_address']) ?></p>
    <p>Payment: <?= e($d['payment_method']) ?> — <span class="pay"><?= e($d['payment_status']) ?></span></p>
  </section>
  <section class="card">
    <h2>Update status</h2>
    <?php if ($d['status'] === 'Delivered'): ?>
      <p>This order was delivered on <?= e(date('d M Y, h:i A', strtotime($d['delivery_date']))) ?>.</p>
    <?php else: $next = $d['status'] === 'Pending' ? 'Out for Delivery' : 'Delivered'; ?>
      <form id="statusForm" novalidate>
        <input type="hidden" name="id" value="<?= $d['delivery_id'] ?>">
        <input type="hidden" name="status" value="<?= $next ?>">
        <label>Note (optional) <textarea name="note" rows="2" maxlength="200" data-rules="max:200" placeholder="e.g. Left with the guard"></textarea></label>
        <small class="error"></small>
        <button class="btn <?= $next === 'Delivered' ? 'green' : '' ?>">Mark as <?= $next ?></button>
      </form>
    <?php endif; ?>
  </section>
</div>
<section class="card">
  <h2>Items</h2>
  <table><thead><tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Subtotal</th></tr></thead><tbody>
  <?php foreach ($d['items'] as $it): ?>
    <tr><td><?= e($it['product']) ?></td><td><?= $it['quantity'] ?></td><td><?= tk($it['unit_price']) ?></td><td><?= tk($it['quantity'] * $it['unit_price']) ?></td></tr>
  <?php endforeach; ?>
  <tr class="total"><td colspan="3">Total</td><td><?= tk($d['total_amount']) ?></td></tr>
  </tbody></table>
</section>
<section class="card">
  <h2>Status timeline</h2>
  <ul class="timeline" id="timeline">
  <?php foreach ($d['status_log'] as $l): ?>
    <li><?= badge($l['status']) ?> <span><?= e(date('d M Y, h:i A', strtotime($l['time']))) ?></span> <?= $l['note'] ? '— ' . e($l['note']) : '' ?></li>
  <?php endforeach; ?>
  </ul>
</section>
