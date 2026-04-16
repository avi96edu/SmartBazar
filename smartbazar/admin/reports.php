<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

if (isset($_GET['close'])) {
    $id = (int)$_GET['close'];
    db()->prepare("UPDATE reports SET status='closed' WHERE id=?")->execute([$id]);
    set_flash('success','Report closed.');
    redirect('/admin/reports.php');
}

$stmt = db()->query("SELECT r.*, u.name AS reporter_name
                     FROM reports r
                     JOIN users u ON u.id=r.user_id
                     ORDER BY r.created_at DESC
                     LIMIT 200");
$reports = $stmt->fetchAll();
?>

<h3>Reports (Fake product/seller)</h3>
<div class="table-responsive">
<table class="table align-middle">
  <thead><tr><th>ID</th><th>Date</th><th>Reporter</th><th>Reason</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($reports as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td><?= esc($r['created_at']) ?></td>
        <td><?= esc($r['reporter_name']) ?></td>
        <td><?= esc($r['reason']) ?></td>
        <td><span class="badge text-bg-secondary badge-status"><?= esc($r['status']) ?></span></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/admin/report_view.php?id=' . (int)$r['id'])) ?>">View</a>
          <?php if ($r['status'] === 'open'): ?>
            <a class="btn btn-sm btn-success" href="<?= esc(url('/admin/reports.php?close=' . (int)$r['id'])) ?>">Close</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$reports): ?>
      <tr><td colspan="6" class="text-muted">No reports.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
