<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('customer');
require_active($u);

$itemId = (int)($_GET['item_id'] ?? 0);
$stmt = db()->prepare("SELECT oi.*, o.user_id, p.name, p.id AS product_id
                       FROM order_items oi
                       JOIN orders o ON o.id=oi.order_id
                       JOIN products p ON p.id=oi.product_id
                       WHERE oi.id=? AND o.user_id=? LIMIT 1");
$stmt->execute([$itemId, $u['id']]);
$it = $stmt->fetch();
if (!$it) { echo '<div class="alert alert-danger">Item not found.</div>'; require_once __DIR__ . '/../includes/footer.php'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $comment = trim($_POST['comment'] ?? '');

    $check = db()->prepare("SELECT id FROM reviews WHERE user_id=? AND product_id=? LIMIT 1");
    $check->execute([$u['id'], $it['product_id']]);
    if ($check->fetch()) {
        set_flash('warning', 'You already reviewed this product.');
        redirect('/product.php?id=' . (int)$it['product_id']);
    }

    db()->prepare("INSERT INTO reviews(user_id, product_id, rating, comment) VALUES(?,?,?,?)")
      ->execute([$u['id'], $it['product_id'], $rating, $comment]);

    set_flash('success', 'Thanks for your review!');
    redirect('/product.php?id=' . (int)$it['product_id']);
}
?>

<h3>Review & Rating</h3>
<div class="card p-3" style="max-width: 640px">
  <div class="text-muted">Product</div>
  <div class="fw-semibold mb-2"><?= esc($it['name']) ?></div>

  <form method="post">
    <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
    <div class="mb-2">
      <label class="form-label">Rating (1-5)</label>
      <select class="form-select" name="rating">
        <option value="5">5 - Excellent</option>
        <option value="4">4 - Good</option>
        <option value="3">3 - Average</option>
        <option value="2">2 - Bad</option>
        <option value="1">1 - Very bad</option>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Comment</label>
      <textarea class="form-control" name="comment" rows="3" placeholder="Write your experience..."></textarea>
    </div>
    <button class="btn btn-primary">Submit</button>
  </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
