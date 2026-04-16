<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('seller');
require_active($u);

$id = (int)($_GET['id'] ?? 0);
$p = null;
if ($id) {
    $stmt = db()->prepare("SELECT * FROM products WHERE id=? AND seller_id=? LIMIT 1");
    $stmt->execute([$id, $u['id']]);
    $p = $stmt->fetch();
    if (!$p) { set_flash('danger','Product not found.'); redirect('/seller/products.php'); }
}

$cats = db()->query("SELECT id,name FROM categories ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim($_POST['name'] ?? '');
    $category = (int)($_POST['category_id'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $desc = trim($_POST['description'] ?? '');
    $imagePath = $p['image_path'] ?? null;

    if ($name === '' || !$category || $price <= 0) {
        set_flash('danger', 'Name, category and valid price are required.');
        redirect('/seller/product_form.php' . ($id ? '?id=' . $id : ''));
    }

    if (!empty($_FILES['image']['name'])) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            set_flash('danger', 'Upload error.');
            redirect('/seller/product_form.php' . ($id ? '?id=' . $id : ''));
        }
        if ($_FILES['image']['size'] > MAX_UPLOAD_MB * 1024 * 1024) {
            set_flash('danger', 'Image too large (max ' . MAX_UPLOAD_MB . 'MB).');
            redirect('/seller/product_form.php' . ($id ? '?id=' . $id : ''));
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','webp'], true)) {
            set_flash('danger', 'Only jpg/png/webp allowed.');
            redirect('/seller/product_form.php' . ($id ? '?id=' . $id : ''));
        }

        if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0777, true);
        $fname = 'p_' . $u['id'] . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = UPLOAD_DIR . '/' . $fname;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            set_flash('danger', 'Failed to save image.');
            redirect('/seller/product_form.php' . ($id ? '?id=' . $id : ''));
        }
        $imagePath = '/uploads/' . $fname;
    }

    if ($id) {
        $stmt = db()->prepare("UPDATE products SET name=?, category_id=?, price=?, stock=?, description=?, image_path=? WHERE id=? AND seller_id=?");
        $stmt->execute([$name,$category,$price,$stock,$desc,$imagePath,$id,$u['id']]);
        set_flash('success', 'Product updated.');
    } else {
        $stmt = db()->prepare("INSERT INTO products(seller_id, category_id, name, price, stock, description, image_path, is_active) VALUES(?,?,?,?,?,?,?,1)");
        $stmt->execute([$u['id'],$category,$name,$price,$stock,$desc,$imagePath]);
        set_flash('success', 'Product added.');
    }
    redirect('/seller/products.php');
}
?>

<h3><?= $id ? 'Edit Product' : 'Add Product' ?></h3>
<div class="row">
  <div class="col-lg-7">
    <form method="post" enctype="multipart/form-data" class="card p-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <div class="mb-2">
        <label class="form-label">Name</label>
        <input class="form-control" name="name" value="<?= esc($p['name'] ?? '') ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Category</label>
        <select class="form-select" name="category_id" required>
          <option value="">Select</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ($p && (int)$p['category_id']===(int)$c['id']) ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="row">
        <div class="col-md-6 mb-2">
          <label class="form-label">Price (৳)</label>
          <input class="form-control" type="number" step="0.01" name="price" value="<?= esc((string)($p['price'] ?? '')) ?>" required>
        </div>
        <div class="col-md-6 mb-2">
          <label class="form-label">Stock</label>
          <input class="form-control" type="number" name="stock" value="<?= esc((string)($p['stock'] ?? 0)) ?>" required>
        </div>
      </div>
      <div class="mb-2">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="4"><?= esc($p['description'] ?? '') ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">Product Image</label>
        <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        <?php if (!empty($p['image_path'])): ?>
          <div class="form-text">Current: <?= esc($p['image_path']) ?></div>
        <?php endif; ?>
      </div>
      <button class="btn btn-primary"><?= $id ? 'Save' : 'Create' ?></button>
      <a class="btn btn-outline-secondary mt-2" href="<?= esc(url('/seller/products.php')) ?>">Back</a>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
