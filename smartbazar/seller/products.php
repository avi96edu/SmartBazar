<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('seller');
require_active($u);

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    db()->prepare("UPDATE products SET is_active=0 WHERE id=? AND seller_id=?")->execute([$id, $u['id']]);
    set_flash('info', 'Product removed.');
    redirect('/seller/products.php');
}

$stmt = db()->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.seller_id=? ORDER BY p.created_at DESC");
$stmt->execute([$u['id']]);
$products = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">My Products</h3>
  <a class="btn btn-primary" href="<?= esc(url('/seller/product_form.php')) ?>">Add product</a>
</div>

<div class="table-responsive">
  <table class="table align-middle">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><img src="<?= esc($p['image_path'] ? url($p['image_path']) : url('/assets/placeholder.png')) ?>" style="width:56px;height:56px;object-fit:cover" class="rounded border" alt=""></td>
          <td><?= esc($p['name']) ?></td>
          <td><?= esc($p['category_name']) ?></td>
          <td>৳ <?= esc(money((float)$p['price'])) ?></td>
          <td><?= (int)$p['stock'] ?></td>
          <td><?= $p['is_active'] ? '<span class="badge text-bg-success">active</span>' : '<span class="badge text-bg-danger">inactive</span>' ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/seller/product_form.php?id=' . (int)$p['id'])) ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="<?= esc(url('/seller/products.php?delete=' . (int)$p['id'])) ?>" onclick="return confirm('Remove this product?')">Remove</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$products): ?>
        <tr><td colspan="7" class="text-muted">No products yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
