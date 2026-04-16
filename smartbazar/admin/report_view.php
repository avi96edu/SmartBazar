<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT r.*, u.name AS reporter_name, u.email AS reporter_email
                       FROM reports r JOIN users u ON u.id=r.user_id WHERE r.id=? LIMIT 1");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) { echo '<div class="alert alert-danger">Report not found.</div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }

$p = null; $s = null;
if (!empty($r['product_id'])) {
    $pstmt = db()->prepare("SELECT id,name FROM products WHERE id=?");
    $pstmt->execute([(int)$r['product_id']]);
    $p = $pstmt->fetch();
}
if (!empty($r['seller_id'])) {
    $sstmt = db()->prepare("SELECT id,name,email,status FROM users WHERE id=?");
    $sstmt->execute([(int)$r['seller_id']]);
    $s = $sstmt->fetch();
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Report #<?= (int)$r['id'] ?></h3>
  <a class="btn btn-outline-secondary" href="<?= esc(url('/admin/reports.php')) ?>">Back</a>
</div>

<div class="card p-3" style="max-width: 840px">
  <div class="row">
    <div class="col-md-6"><div class="text-muted">Reporter</div><div class="fw-semibold"><?= esc($r['reporter_name']) ?> (<?= esc($r['reporter_email']) ?>)</div></div>
    <div class="col-md-3"><div class="text-muted">Status</div><div class="fw-semibold"><?= esc($r['status']) ?></div></div>
    <div class="col-md-3"><div class="text-muted">Date</div><div class="fw-semibold"><?= esc($r['created_at']) ?></div></div>
  </div>
  <div class="mt-2"><div class="text-muted">Reason</div><div class="fw-semibold"><?= esc($r['reason']) ?></div></div>
  <div class="mt-2"><div class="text-muted">Details</div><div><?= nl2br(esc($r['details'] ?? '')) ?></div></div>

  <hr>
  <div class="row">
    <div class="col-md-6">
      <div class="text-muted">Target product</div>
      <div><?= $p ? ('#' . (int)$p['id'] . ' - ' . esc($p['name'])) : '<span class="text-muted">N/A</span>' ?></div>
    </div>
    <div class="col-md-6">
      <div class="text-muted">Target seller</div>
      <div>
        <?php if ($s): ?>
          #<?= (int)$s['id'] ?> - <?= esc($s['name']) ?> (<?= esc($s['email']) ?>) • status: <?= esc($s['status']) ?>
        <?php else: ?>
          <span class="text-muted">N/A</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="mt-3">
    <div class="alert alert-warning mb-0">
      Suggested admin actions: verify seller/product, ban user if fraudulent, deactivate product, and close report.
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
