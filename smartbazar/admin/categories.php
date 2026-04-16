<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim($_POST['name'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    if ($name === '') {
        set_flash('danger', 'Category name required.');
        redirect('/admin/categories.php');
    }

    if ($id) {
        db()->prepare("UPDATE categories SET name=? WHERE id=?")->execute([$name, $id]);
        set_flash('success', 'Category updated.');
    } else {
        db()->prepare("INSERT INTO categories(name) VALUES(?)")->execute([$name]);
        set_flash('success', 'Category created.');
    }
    redirect('/admin/categories.php');
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    db()->prepare("DELETE FROM categories WHERE id=?")->execute([$id]);
    set_flash('info', 'Category deleted.');
    redirect('/admin/categories.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = db()->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}

$cats = db()->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<h3>Product Categories</h3>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card p-3">
      <h5 class="mb-3"><?= $edit ? 'Edit category' : 'Add category' ?></h5>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="mb-2">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?= esc($edit['name'] ?? '') ?>" required>
        </div>
        <button class="btn btn-primary"><?= $edit ? 'Save' : 'Create' ?></button>
        <?php if ($edit): ?>
          <a class="btn btn-outline-secondary" href="<?= esc(url('/admin/categories.php')) ?>">Cancel</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card p-3">
      <h5 class="mb-3">All categories</h5>
      <div class="table-responsive">
        <table class="table">
          <thead><tr><th>ID</th><th>Name</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($cats as $c): ?>
              <tr>
                <td><?= (int)$c['id'] ?></td>
                <td><?= esc($c['name']) ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/admin/categories.php?edit=' . (int)$c['id'])) ?>">Edit</a>
                  <a class="btn btn-sm btn-outline-danger" href="<?= esc(url('/admin/categories.php?delete=' . (int)$c['id'])) ?>" onclick="return confirm('Delete category?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$cats): ?>
              <tr><td colspan="3" class="text-muted">No categories.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
