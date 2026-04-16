<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');
$id = (int)($_GET['id'] ?? 0);

$stmt = db()->prepare("SELECT o.*, u.name AS customer_name, u.email AS customer_email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=? LIMIT 1");
$stmt->execute([$id]);
$o = $stmt->fetch();
if (!$o) { echo '<div class="alert alert-danger">Order not found.</div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }

$itemStmt = db()->prepare("SELECT oi.*, p.name AS product_name, us.name AS seller_name
                           FROM order_items oi
                           JOIN products p ON p.id=oi.product_id
                           JOIN users us ON us.id=oi.seller_id
                           WHERE oi.order_id=?");
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $status = $_POST['status'] ?? $o['status'];
    $allowed = ['pending','processing','shipped','delivered','cancelled'];
    if (!in_array($status, $allowed, true)) $status = $o['status'];

    db()->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status, $id]);
    set_flash('success', 'Order updated.');
    redirect('/admin/order_view.php?id=' . $id);
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Order #<?= (int)$o['id'] ?></h3>
  <a class="btn btn-outline-secondary" href="<?= esc(url('/admin/orders.php')) ?>">Back</a>
</div>

<div class="card p-3 mb-3">
  <div class="row">
    <div class="col-md-6"><div class="text-muted">Customer</div><div class="fw-semibold"><?= esc($o['customer_name']) ?> (<?= esc($o['customer_email']) ?>)</div></div>
    <div class="col-md-3"><div class="text-muted">Total</div><div class="fw-semibold">৳ <?= esc(money((float)$o['total_amount'])) ?></div></div>
    <div class="col-md-3"><div class="text-muted">Payment</div><div class="fw-semibold"><?= esc($o['payment_method']) ?></div></div>
  </div>
  <div class="mt-2"><div class="text-muted">Shipping</div><div><?= nl2br(esc($o['shipping_address'])) ?></div></div>

  <form method="post" class="mt-3 d-flex gap-2 align-items-end">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <div>
      <label class="form-label">Order status</label>
      <select class="form-select" name="status">
        <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $o['status']===$s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary">Save</button>
  </form>
</div>

<h5>Items</h5>
<div class="table-responsive">
<table class="table align-middle">
  <thead><tr><th>Product</th><th>Seller</th><th>Qty</th><th>Unit</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= esc($it['product_name']) ?></td>
        <td><?= esc($it['seller_name']) ?></td>
        <td><?= (int)$it['quantity'] ?></td>
        <td>৳ <?= esc(money((float)$it['unit_price'])) ?></td>
        <td><span class="badge text-bg-secondary badge-status"><?= esc($it['status']) ?></span></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
