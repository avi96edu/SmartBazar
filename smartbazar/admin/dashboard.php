<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

$pdo = db();
$pendingUsers = (int)($pdo->query("SELECT COUNT(*) AS c FROM users WHERE status='pending' AND role IN ('seller','customer')")->fetch()['c'] ?? 0);
$cats = (int)($pdo->query("SELECT COUNT(*) AS c FROM categories")->fetch()['c'] ?? 0);
$orders = (int)($pdo->query("SELECT COUNT(*) AS c FROM orders")->fetch()['c'] ?? 0);
$reports = (int)($pdo->query("SELECT COUNT(*) AS c FROM reports WHERE status='open'")->fetch()['c'] ?? 0);
?>

<h3>Admin Dashboard</h3>
<div class="row g-3">
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted">Pending Users</div>
      <div class="fs-3 fw-semibold"><?= $pendingUsers ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/admin/users.php')) ?>">Approve users</a>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted">Categories</div>
      <div class="fs-3 fw-semibold"><?= $cats ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/admin/categories.php')) ?>">Manage</a>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted">Orders</div>
      <div class="fs-3 fw-semibold"><?= $orders ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/admin/orders.php')) ?>">View all</a>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card p-3">
      <div class="text-muted">Open Reports</div>
      <div class="fs-3 fw-semibold"><?= $reports ?></div>
      <a class="btn btn-sm btn-outline-primary mt-2" href="<?= esc(url('/admin/reports.php')) ?>">Review</a>
    </div>
  </div>
</div>

<div class="mt-4">
  <div class="alert alert-info">
    Admin can approve/monitor/remove sellers and customers, manage categories, and view all orders & transactions.
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
