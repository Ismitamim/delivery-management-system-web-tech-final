<?php $showActions = $showActions ?? true; ?>
<?php if (!$rows): ?>
  <p class="empty">No orders found.</p>
<?php else: ?>
<div class="table-wrap"><table>
  <thead><tr><th>Order</th><th>Customer</th><th>Area</th><th>Amount</th><th>Payment</th><th>Status</th><th><?= $showActions ? 'Action' : 'Delivered' ?></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $d): ?>
    <tr id="row-<?= $d['delivery_id'] ?>">
      <td><a href="<?= url('c=delivery&a=details&id=' . $d['delivery_id']) ?>">#<?= $d['order_id'] ?></a><br><small><?= e(date('d M, h:i A', strtotime($d['assigned_date']))) ?></small></td>
      <td><?= e($d['customer_name']) ?><br><small><?= e($d['customer_phone']) ?></small></td>
      <td><?= e($d['area']) ?></td>
      <td><?= tk($d['total_amount']) ?></td>
      <td><?= e($d['payment_method']) ?><br><small class="pay"><?= e($d['payment_status']) ?></small></td>
      <td class="status-cell"><?= badge($d['status']) ?></td>
      <td>
        <?php if (!$showActions): ?>
          <?= e(date('d M Y, h:i A', strtotime($d['delivery_date']))) ?>
        <?php elseif ($d['status'] === 'Pending'): ?>
          <button class="btn sm js-status" data-id="<?= $d['delivery_id'] ?>" data-status="Out for Delivery">Start delivery</button>
        <?php elseif ($d['status'] === 'Out for Delivery'): ?>
          <button class="btn sm green js-status" data-id="<?= $d['delivery_id'] ?>" data-status="Delivered">Mark delivered</button>
        <?php endif; ?>
        <button class="btn sm ghost js-quick" data-id="<?= $d['delivery_id'] ?>">Quick view</button>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>
<div id="modal" class="modal" hidden><div class="modal-box"><button class="close" type="button">×</button><div class="modal-body"></div></div></div>
