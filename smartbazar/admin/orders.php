<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

$stmt = db()->query("SELECT o.*, u.name AS customer_name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.created_at DESC LIMIT 200");
$orders = $stmt->fetchAll();
?>

<h3>All Orders</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>#</th><th>Date</th><th>Customer</th><th>Status</th><th>Total</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= (int)$o['id'] ?></td>
          <td><?= esc($o['created_at']) ?></td>
          <td><?= esc($o['customer_name']) ?></td>
          <td><span class="badge text-bg-secondary badge-status"><?= esc($o['status']) ?></span></td>
          <td>৳ <?= esc(money((float)$o['total_amount'])) ?></td>
          <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="<?= esc(url('/admin/order_view.php?id=' . (int)$o['id'])) ?>">View</a></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$orders): ?>
        <tr><td colspan="6" class="text-muted">No orders.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
