<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT id,name,email,phone,address,role,status,created_at FROM users WHERE id=? AND role IN ('seller','customer') LIMIT 1");
$stmt->execute([$id]);
$x = $stmt->fetch();
if (!$x) { echo '<div class="alert alert-danger">User not found.</div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }

$extra = [];
if ($x['role'] === 'seller') {
    $s1 = db()->prepare("SELECT COUNT(*) AS c FROM products WHERE seller_id=? AND is_active=1");
    $s1->execute([$id]);
    $prod = (int)($s1->fetch()['c'] ?? 0);
    $s2 = db()->prepare("SELECT SUM(quantity*unit_price) AS rev FROM order_items WHERE seller_id=? AND status='delivered'");
    $s2->execute([$id]);
    $rev = (float)($s2->fetch()['rev'] ?? 0);
    $extra = ['products'=>$prod, 'revenue'=>$rev];
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Monitor User</h3>
  <a class="btn btn-outline-secondary" href="<?= esc(url('/admin/users.php')) ?>">Back</a>
</div>

<div class="card p-3" style="max-width: 760px">
  <div class="row">
    <div class="col-md-6"><div class="text-muted">Name</div><div class="fw-semibold"><?= esc($x['name']) ?></div></div>
    <div class="col-md-6"><div class="text-muted">Email</div><div class="fw-semibold"><?= esc($x['email']) ?></div></div>
  </div>
  <div class="row mt-2">
    <div class="col-md-4"><div class="text-muted">Role</div><div><?= esc($x['role']) ?></div></div>
    <div class="col-md-4"><div class="text-muted">Status</div><div><?= esc($x['status']) ?></div></div>
    <div class="col-md-4"><div class="text-muted">Joined</div><div><?= esc($x['created_at']) ?></div></div>
  </div>
  <div class="mt-2"><div class="text-muted">Phone</div><div><?= esc($x['phone'] ?? '-') ?></div></div>
  <div class="mt-2"><div class="text-muted">Address</div><div><?= nl2br(esc($x['address'] ?? '-')) ?></div></div>

  <?php if ($extra): ?>
    <hr>
    <div class="row">
      <div class="col-md-6"><div class="text-muted">Active Products</div><div class="fw-semibold"><?= (int)$extra['products'] ?></div></div>
      <div class="col-md-6"><div class="text-muted">Delivered Revenue</div><div class="fw-semibold">৳ <?= esc(money((float)$extra['revenue'])) ?></div></div>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
