<?php
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT p.*, c.name AS category_name, u.name AS seller_name, u.id AS seller_id
                       FROM products p
                       JOIN categories c ON c.id=p.category_id
                       JOIN users u ON u.id=p.seller_id
                       WHERE p.id=? LIMIT 1");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p || !$p['is_active']) {
    echo '<div class="alert alert-danger">Product not found.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    if ($qty > (int)$p['stock']) $qty = (int)$p['stock'];

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + $qty;

    set_flash('success', 'Added to cart.');
    redirect('/cart.php');
}

$reviewsStmt = db()->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? ORDER BY r.created_at DESC LIMIT 10");
$reviewsStmt->execute([$id]);
$reviews = $reviewsStmt->fetchAll();

$avgStmt = db()->prepare("SELECT AVG(rating) AS avg_rating, COUNT(*) AS cnt FROM reviews WHERE product_id=?");
$avgStmt->execute([$id]);
$avg = $avgStmt->fetch();
$avgRating = $avg['avg_rating'] ? round((float)$avg['avg_rating'], 1) : null;
?>

<div class="row g-4">
  <div class="col-lg-5">
    <img class="img-fluid rounded border" src="<?= esc($p['image_path'] ? url($p['image_path']) : url('/assets/placeholder.png')) ?>" alt="">
  </div>
  <div class="col-lg-7">
    <h3 class="mb-1"><?= esc($p['name']) ?></h3>
    <div class="text-muted">Category: <?= esc($p['category_name']) ?> • Seller: <?= esc($p['seller_name']) ?></div>
    <div class="mt-2 fs-4 fw-semibold">৳ <?= esc(money((float)$p['price'])) ?></div>
    <div class="text-muted">Stock: <?= (int)$p['stock'] ?></div>
    <div class="mt-2">
      <?php if ($avgRating !== null): ?>
        <span class="badge text-bg-warning">★ <?= esc((string)$avgRating) ?>/5</span>
        <span class="text-muted small">(<?= (int)$avg['cnt'] ?> reviews)</span>
      <?php else: ?>
        <span class="text-muted small">No reviews yet</span>
      <?php endif; ?>
    </div>
    <p class="mt-3"><?= nl2br(esc($p['description'])) ?></p>

    <form method="post" class="d-flex gap-2 align-items-end">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <div style="width: 120px">
        <label class="form-label">Qty</label>
        <input class="form-control" type="number" name="qty" min="1" max="<?= (int)$p['stock'] ?>" value="1">
      </div>
      <button class="btn btn-primary" type="submit">Add to cart</button>
      <a class="btn btn-outline-danger" href="<?= esc(url('/report.php?product_id=' . (int)$p['id'] . '&seller_id=' . (int)$p['seller_id'])) ?>">Report</a>
    </form>
  </div>
</div>

<hr class="my-4">

<h5>Latest Reviews</h5>
<?php if (!$reviews): ?>
  <div class="text-muted">No reviews yet. After purchasing, customers can rate and review.</div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($reviews as $r): ?>
      <div class="list-group-item">
        <div class="d-flex justify-content-between">
          <div class="fw-semibold"><?= esc($r['name']) ?></div>
          <div class="text-warning">★ <?= (int)$r['rating'] ?>/5</div>
        </div>
        <div class="small text-muted"><?= esc($r['created_at']) ?></div>
        <div class="mt-2"><?= nl2br(esc($r['comment'])) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
