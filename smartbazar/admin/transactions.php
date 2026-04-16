<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

$stmt = db()->query("SELECT t.*, o.user_id, u.name AS customer_name
                     FROM transactions t
                     JOIN orders o ON o.id=t.order_id
                     JOIN users u ON u.id=o.user_id
                     ORDER BY t.created_at DESC
                     LIMIT 200");
$tx = $stmt->fetchAll();
?>

<h3>All Transactions</h3>
<div class="table-responsive">
<table class="table align-middle">
  <thead><tr><th>ID</th><th>Order</th><th>Date</th><th>Customer</th><th>Amount</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($tx as $t): ?>
      <tr>
        <td><?= (int)$t['id'] ?></td>
        <td>#<?= (int)$t['order_id'] ?></td>
        <td><?= esc($t['created_at']) ?></td>
        <td><?= esc($t['customer_name']) ?></td>
        <td>৳ <?= esc(money((float)$t['amount'])) ?></td>
        <td><span class="badge text-bg-secondary badge-status"><?= esc($t['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$tx): ?>
      <tr><td colspan="6" class="text-muted">No transactions.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
