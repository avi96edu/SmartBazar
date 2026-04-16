<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('seller');

$prodStmt = db()->prepare("SELECT COUNT(*) AS c FROM products WHERE seller_id=? AND is_active=1");
$prodStmt->execute([$u['id']]);
$prodCount = (int)($prodStmt->fetch()['c'] ?? 0);

$orderStmt = db()->prepare("SELECT COUNT(*) AS c FROM order_items WHERE seller_id=? AND status IN ('pending','processing')");
$orderStmt->execute([$u['id']]);
$openOrders = (int)($orderStmt->fetch()['c'] ?? 0);

$earnStmt = db()->prepare("SELECT SUM(quantity * unit_price) AS s FROM order_items WHERE seller_id=? AND status='delivered'");
$earnStmt->execute([$u['id']]);
$earn = (float)($earnStmt->fetch()['s'] ?? 0);
?>

<h3>Seller Dashboard</h3>
<?php if ($u['status'] !== 'active'): ?>
  <div class="alert alert-warning">
    Your account is <b><?= esc($u['status']) ?></b>. Product upload and order management requires Admin approval.
  </div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Active Products</div>
      <div class="fs-3 fw-semibold"><?= $prodCount ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/seller/products.php')) ?>">Manage products</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Open Orders</div>
      <div class="fs-3 fw-semibold"><?= $openOrders ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/seller/orders.php')) ?>">View orders</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Total Earnings</div>
      <div class="fs-3 fw-semibold">৳ <?= esc(money($earn)) ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/seller/stats.php')) ?>">Performance</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
