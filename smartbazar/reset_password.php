<?php
require_once __DIR__ . '/includes/header.php';

// Simple classroom-friendly "reset" (no email sending):
// User must provide matching email + phone, then can set a new password.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $new = $_POST['new'] ?? '';
    $new2 = $_POST['new2'] ?? '';

    if ($new !== $new2) {
        set_flash('danger', 'Passwords do not match.');
        redirect('/reset_password.php');
    }

    $stmt = db()->prepare("SELECT id FROM users WHERE email=? AND phone=? LIMIT 1");
    $stmt->execute([$email, $phone]);
    $row = $stmt->fetch();
    if (!$row) {
        set_flash('danger', 'Account not found (email+phone mismatch).');
        redirect('/reset_password.php');
    }
    $hash = password_hash($new, PASSWORD_DEFAULT);
    $stmt = db()->prepare("UPDATE users SET password_hash=? WHERE id=?");
    $stmt->execute([$hash, (int)$row['id']]);

    set_flash('success', 'Password reset successful. You can login now.');
    redirect('/login.php');
}
?>

<h3>Reset password</h3>
<div class="row">
  <div class="col-lg-5">
    <form method="post" class="card p-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <div class="mb-2">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Phone (must match your profile)</label>
        <input class="form-control" name="phone" required>
      </div>
      <div class="mb-2">
        <label class="form-label">New password</label>
        <input class="form-control" type="password" name="new" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm new password</label>
        <input class="form-control" type="password" name="new2" required>
      </div>
      <button class="btn btn-primary">Reset</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
