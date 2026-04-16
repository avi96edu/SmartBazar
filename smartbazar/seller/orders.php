<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('seller');
require_active($u);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $itemId = (int)($_POST['item_id'] ?? 0);
    $status = $_POST['status'] ?? 'pending';
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    if (!in_array($status, $allowed, true)) $status = 'pending';

    db()->prepare("UPDATE order_items SET status=? WHERE id=? AND seller_id=?")
      ->execute([$status, $itemId, $u['id']]);
    set_flash('success', 'Order status updated.');
    redirect('/seller/orders.php');
}

$stmt = db()->prepare("SELECT oi.*, o.created_at, p.name AS product_name, u2.name AS customer_name
                       FROM order_items oi
                       JOIN orders o ON o.id=oi.order_id
                       JOIN products p ON p.id=oi.product_id
                       JOIN users u2 ON u2.id=o.user_id
                       WHERE oi.seller_id=?
                       ORDER BY o.created_at DESC
                       LIMIT 80");
$stmt->execute([$u['id']]);
$items = $stmt->fetchAll();
?>

<h3>Received Orders</h3>
<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Order</th><th>Date</th><th>Customer</th><th>Product</th><th>Qty</th><th>Status</th><th>Update</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td>#<?= (int)$it['order_id'] ?></td>
          <td><?= esc($it['created_at']) ?></td>
          <td><?= esc($it['customer_name']) ?></td>
          <td><?= esc($it['product_name']) ?></td>
          <td><?= (int)$it['quantity'] ?></td>
          <td><span class="badge text-bg-secondary badge-status"><?= esc($it['status']) ?></span></td>
          <td>
            <form method="post" class="d-flex gap-2">
              <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
              <input type="hidden" name="item_id" value="<?= (int)$it['id'] ?>">
              <select class="form-select form-select-sm" name="status">
                <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                  <option value="<?= $s ?>" <?= $it['status']===$s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-sm btn-primary">Save</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$items): ?>
        <tr><td colspan="7" class="text-muted">No orders received yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
