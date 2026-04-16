<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('customer');

$pendingMsg = ($u['status'] !== 'active');

$stmt = db()->prepare("SELECT COUNT(*) AS c FROM orders WHERE user_id=?");
$stmt->execute([$u['id']]);
$orderCount = (int)($stmt->fetch()['c'] ?? 0);
?>

<h3>Customer Dashboard</h3>
<?php if ($pendingMsg): ?>
  <div class="alert alert-warning">
    Your account is <b><?= esc($u['status']) ?></b>. You can browse products, but ordering/review/report requires Admin approval.
  </div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Your Orders</div>
      <div class="fs-3 fw-semibold"><?= $orderCount ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/customer/orders.php')) ?>">View orders</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Cart</div>
      <div class="fs-3 fw-semibold"><?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/cart.php')) ?>">Open cart</a>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Quick Links</div>
      <div class="mt-2 d-grid gap-2">
        <a class="btn btn-outline-secondary btn-sm" href="<?= esc(url('/index.php')) ?>">Shop</a>
        <a class="btn btn-outline-secondary btn-sm" href="<?= esc(url('/profile.php')) ?>">Manage profile</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
