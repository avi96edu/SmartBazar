<?php
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $role = $_POST['role'] ?? 'customer';
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!in_array($role, ['seller', 'customer'], true)) $role = 'customer';

    if ($name === '' || $email === '' || $pass === '') {
        set_flash('danger', 'Name, Email and Password are required.');
        redirect('/register.php');
    }
    if ($pass !== $pass2) {
        set_flash('danger', 'Passwords do not match.');
        redirect('/register.php');
    }

    $stmt = db()->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        set_flash('danger', 'Email already exists.');
        redirect('/register.php');
    }

    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $status = 'pending'; // Admin approval required
    $stmt = db()->prepare("INSERT INTO users(name,email,phone,address,role,status,password_hash) VALUES(?,?,?,?,?,?,?)");
    $stmt->execute([$name,$email,$phone,$address,$role,$status,$hash]);

    set_flash('success', 'Registration successful. Your account is pending Admin approval.');
    redirect('/login.php');
}
?>

<h3>Create account</h3>
<div class="row">
  <div class="col-lg-6">
    <form method="post" class="card p-3">
      <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
      <div class="mb-2">
        <label class="form-label">Full name</label>
        <input class="form-control" name="name" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Phone</label>
        <input class="form-control" name="phone">
      </div>
      <div class="mb-2">
        <label class="form-label">Address</label>
        <textarea class="form-control" name="address" rows="2"></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label">Register as</label>
        <select class="form-select" name="role">
          <option value="customer">Customer</option>
          <option value="seller">Seller</option>
        </select>
        <div class="form-text">Admin accounts are created from the database seed.</div>
      </div>
      <div class="mb-2">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm password</label>
        <input class="form-control" type="password" name="password2" required>
      </div>
      <button class="btn btn-primary">Register</button>
      <div class="mt-2 small">Already have an account? <a href="<?= esc(url('/login.php')) ?>">Login</a></div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
