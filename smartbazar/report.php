<?php
require_once __DIR__ . '/includes/header.php';
$u = require_login();
if ($u['role'] !== 'customer') {
    set_flash('warning', 'Only customers can submit reports.');
    redirect('/dashboard.php');
}
require_active($u);

$productId = (int)($_GET['product_id'] ?? 0);
$sellerId = (int)($_GET['seller_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $productId = (int)($_POST['product_id'] ?? 0);
    $sellerId = (int)($_POST['seller_id'] ?? 0);
    $reason = trim($_POST['reason'] ?? '');
    $details = trim($_POST['details'] ?? '');

    if ($reason === '') {
        set_flash('danger', 'Reason is required.');
        redirect('/report.php?product_id=' . $productId . '&seller_id=' . $sellerId);
    }

    $stmt = db()->prepare("INSERT INTO reports(user_id, product_id, seller_id, reason, details, status) VALUES(?,?,?,?,?, 'open')");
    $stmt->execute([$u['id'], $productId ?: null, $sellerId ?: null, $reason, $details]);

    set_flash('success', 'Report submitted. Admin will review.');
    redirect('/dashboard.php');
}
?>

<h3>Report fake product/seller</h3>
<div class="row">
  <div class="col-lg-6">
    <form method="post" class="card p-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <input type="hidden" name="product_id" value="<?= (int)$productId ?>">
      <input type="hidden" name="seller_id" value="<?= (int)$sellerId ?>">

      <div class="mb-2">
        <label class="form-label">Reason</label>
        <select class="form-select" name="reason" required>
          <option value="">Select</option>
          <option>Fake/Counterfeit product</option>
          <option>Misleading description</option>
          <option>Overpriced scam</option>
          <option>Seller suspicious behavior</option>
          <option>Other</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Details (optional)</label>
        <textarea class="form-control" name="details" rows="3"></textarea>
      </div>
      <button class="btn btn-danger">Submit report</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
