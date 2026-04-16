<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('customer');
$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare("SELECT * FROM orders WHERE id=? AND user_id=? LIMIT 1");
$stmt->execute([$id, $u['id']]);
$o = $stmt->fetch();
if (!$o) { echo '<div class="alert alert-danger">Order not found.</div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }

$itemStmt = db()->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?");
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (isset($_POST['cancel']) && $o['status'] === 'pending') {
        db()->prepare("UPDATE orders SET status='cancelled' WHERE id=? AND user_id=?")->execute([$id, $u['id']]);
        set_flash('info', 'Order cancelled.');
        redirect('/customer/order_view.php?id=' . $id);
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Order #<?= (int)$o['id'] ?></h3>
  <a class="btn btn-outline-secondary" href="<?= esc(url('/customer/orders.php')) ?>">Back</a>
</div>

<div class="card p-3 mb-3">
  <div class="row">
    <div class="col-md-4"><div class="text-muted">Status</div><div class="fw-semibold"><?= esc($o['status']) ?></div></div>
    <div class="col-md-4"><div class="text-muted">Payment</div><div class="fw-semibold"><?= esc($o['payment_method']) ?></div></div>
    <div class="col-md-4"><div class="text-muted">Total</div><div class="fw-semibold">৳ <?= esc(money((float)$o['total_amount'])) ?></div></div>
  </div>
  <div class="mt-2">
    <div class="text-muted">Shipping address</div>
    <div><?= nl2br(esc($o['shipping_address'])) ?></div>
  </div>

  <?php if ($o['status'] === 'pending'): ?>
    <form method="post" class="mt-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <button class="btn btn-outline-danger" name="cancel" value="1" onclick="return confirm('Cancel this order?')">Cancel order</button>
    </form>
  <?php endif; ?>
</div>

<h5>Items</h5>
<div class="list-group">
  <?php foreach ($items as $it): ?>
    <div class="list-group-item">
      <div class="d-flex justify-content-between">
        <div>
          <div class="fw-semibold"><?= esc($it['name']) ?></div>
          <div class="small text-muted">Qty: <?= (int)$it['quantity'] ?> • Unit: ৳ <?= esc(money((float)$it['unit_price'])) ?></div>
        </div>
        <div class="text-end">
          <span class="badge text-bg-secondary badge-status"><?= esc($it['status']) ?></span>
          <div class="small">Subtotal: ৳ <?= esc(money((float)$it['quantity'] * (float)$it['unit_price'])) ?></div>
          <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/customer/review.php?item_id=' . (int)$it['id'])) ?>">Review</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
