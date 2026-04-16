<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = db()->prepare("SELECT id, password_hash, status FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    $row = $stmt->fetch();
    if (!$row || !password_verify($pass, $row['password_hash'])) {
        set_flash('danger', 'Invalid email or password.');
        redirect('/login.php');
    }
    if ($row['status'] === 'banned' || $row['status'] === 'deleted') {
        set_flash('danger', 'Your account is disabled. Contact admin.');
        redirect('/login.php');
    }

    login_user((int)$row['id']);
    set_flash('success', 'Welcome back!');
    redirect('/dashboard.php');
}
?>

<h3>Login</h3>
<div class="row">
  <div class="col-lg-5">
    <form method="post" class="card p-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <div class="mb-2">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>
      <button class="btn btn-primary">Login</button>
      <div class="mt-2 small">
        No account? <a href="<?= esc(url('/register.php')) ?>">Register</a> •
        <a href="<?= esc(url('/reset_password.php')) ?>">Reset password</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
