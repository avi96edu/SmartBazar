<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('customer');

$stmt = db()->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT 50");
$stmt->execute([$u['id']]);
$orders = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">My Orders</h3>
  <a class="btn btn-outline-secondary" href="<?= esc(url('/index.php')) ?>">Continue shopping</a>
</div>

<?php if (!$orders): ?>
  <div class="alert alert-info">No orders yet.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table">
      <thead><tr><th>#</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><?= (int)$o['id'] ?></td>
            <td><?= esc($o['created_at']) ?></td>
            <td><span class="badge text-bg-secondary badge-status"><?= esc($o['status']) ?></span></td>
            <td>৳ <?= esc(money((float)$o['total_amount'])) ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= esc(url('/customer/order_view.php?id=' . (int)$o['id'])) ?>">View</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
