<?php
require_once __DIR__ . '/includes/header.php';
$u = require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (isset($_POST['save'])) {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($name === '') {
            set_flash('danger', 'Name is required.');
            redirect('/profile.php');
        }
        $stmt = db()->prepare("UPDATE users SET name=?, phone=?, address=? WHERE id=?");
        $stmt->execute([$name,$phone,$address,$u['id']]);
        set_flash('success', 'Profile updated.');
        redirect('/profile.php');
    }

    if (isset($_POST['delete'])) {
        $stmt = db()->prepare("UPDATE users SET status='deleted' WHERE id=?");
        $stmt->execute([$u['id']]);
        logout_user();
        set_flash('info', 'Your account has been deleted.');
        redirect('/index.php');
    }
}

$u = current_user();
?>

<h3>Profile</h3>
<div class="row">
  <div class="col-lg-6">
    <form method="post" class="card p-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <div class="mb-2">
        <label class="form-label">Role</label>
        <input class="form-control" value="<?= esc($u['role']) ?>" disabled>
      </div>
      <div class="mb-2">
        <label class="form-label">Status</label>
        <input class="form-control" value="<?= esc($u['status']) ?>" disabled>
        <?php if ($u['status'] !== 'active'): ?>
          <div class="form-text">Admin must approve your account before you can use all features.</div>
        <?php endif; ?>
      </div>
      <div class="mb-2">
        <label class="form-label">Name</label>
        <input class="form-control" name="name" value="<?= esc($u['name']) ?>" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Email</label>
        <input class="form-control" value="<?= esc($u['email']) ?>" disabled>
      </div>
      <div class="mb-2">
        <label class="form-label">Phone</label>
        <input class="form-control" name="phone" value="<?= esc($u['phone'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Address</label>
        <textarea class="form-control" name="address" rows="2"><?= esc($u['address'] ?? '') ?></textarea>
      </div>
      <button class="btn btn-primary" name="save" value="1">Save changes</button>
      <button class="btn btn-outline-danger mt-2" name="delete" value="1" onclick="return confirm('Delete account? This will disable your login.')">Delete account</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
