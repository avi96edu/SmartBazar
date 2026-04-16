<?php
require_once __DIR__ . '/includes/header.php';

$cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$q = trim($_GET['q'] ?? '');

$params = [];
$where = "p.is_active=1 AND p.stock > 0 AND u.status='active'";
if ($cat > 0) {
    $where .= " AND p.category_id=?";
    $params[] = $cat;
}
if ($q !== '') {
    $where .= " AND (p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

$sql = "SELECT p.*, c.name AS category_name, u.name AS seller_name
        FROM products p
        JOIN categories c ON c.id=p.category_id
        JOIN users u ON u.id=p.seller_id
        WHERE $where
        ORDER BY p.created_at DESC
        LIMIT 60";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h3 class="mb-0">Shop</h3>
    <div class="text-muted">Browse products from verified sellers</div>
  </div>
  <a class="btn btn-outline-secondary" href="<?= esc(url('/index.php')) ?>">Clear filters</a>
</div>

<div class="row g-3">
  <?php if (!$products): ?>
    <div class="col-12">
      <div class="alert alert-info">No products found.</div>
    </div>
  <?php endif; ?>

  <?php foreach ($products as $p): ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card card-product h-100">
        <img class="card-img-top" src="<?= esc($p['image_path'] ? url($p['image_path']) : url('/assets/placeholder.png')) ?>" alt="">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <h5 class="card-title mb-1"><?= esc($p['name']) ?></h5>
            <span class="badge text-bg-light"><?= esc($p['category_name']) ?></span>
          </div>
          <div class="text-muted small">Seller: <?= esc($p['seller_name']) ?></div>
          <div class="mt-2 fw-semibold">৳ <?= esc(money((float)$p['price'])) ?></div>
          <div class="small text-muted">Stock: <?= (int)$p['stock'] ?></div>
          <a class="btn btn-primary w-100 mt-3" href="<?= esc(url('/product.php?id=' . (int)$p['id'])) ?>">View</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
