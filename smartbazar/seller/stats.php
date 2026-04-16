<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('seller');
require_active($u);

$pdo = db();

$salesStmt = $pdo->prepare("SELECT
  SUM(quantity) AS total_items,
  SUM(quantity * unit_price) AS revenue,
  COUNT(*) AS delivered_items
  FROM order_items
  WHERE seller_id=? AND status='delivered'");
$salesStmt->execute([$u['id']]);
$sum = $salesStmt->fetch();

$topStmt = $pdo->prepare("SELECT p.name, SUM(oi.quantity) AS qty
  FROM order_items oi JOIN products p ON p.id=oi.product_id
  WHERE oi.seller_id=? AND oi.status='delivered'
  GROUP BY oi.product_id
  ORDER BY qty DESC
  LIMIT 5");
$topStmt->execute([$u['id']]);
$top = $topStmt->fetchAll();
?>

<h3>Sales & Performance</h3>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Delivered Items</div>
      <div class="fs-3 fw-semibold"><?= (int)($sum['delivered_items'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Total Units Sold</div>
      <div class="fs-3 fw-semibold"><?= (int)($sum['total_items'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card p-3">
      <div class="text-muted">Total Revenue</div>
      <div class="fs-3 fw-semibold">৳ <?= esc(money((float)($sum['revenue'] ?? 0))) ?></div>
    </div>
  </div>
</div>

<div class="card p-3 mt-3" style="max-width: 640px">
  <h5>Top Products</h5>
  <?php if (!$top): ?>
    <div class="text-muted">No delivered sales yet.</div>
  <?php else: ?>
    <ol class="mb-0">
      <?php foreach ($top as $t): ?>
        <li><?= esc($t['name']) ?> <span class="text-muted">(<?= (int)$t['qty'] ?> sold)</span></li>
      <?php endforeach; ?>
    </ol>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
