<?php
require_once __DIR__ . '/auth.php';
$u = current_user();

$cats = [];
try {
    $cats = db()->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
} catch (Exception $e) {
    // during initial setup before DB import
}
$f = get_flash();
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc(APP_NAME) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= esc(url('/assets/style.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?= esc(url('/index.php')) ?>">Smart Bazar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="<?= esc(url('/index.php')) ?>">Shop</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Categories</a>
          <ul class="dropdown-menu">
            <?php if ($cats): ?>
              <?php foreach ($cats as $c): ?>
                <li><a class="dropdown-item" href="<?= esc(url('/index.php?cat=' . (int)$c['id'])) ?>"><?= esc($c['name']) ?></a></li>
              <?php endforeach; ?>
            <?php else: ?>
              <li><span class="dropdown-item-text text-muted">No categories</span></li>
            <?php endif; ?>
          </ul>
        </li>
      </ul>

      <form class="d-flex me-3" role="search" action="<?= esc(url('/index.php')) ?>" method="get">
        <input class="form-control" name="q" type="search" placeholder="Search products" value="<?= esc($_GET['q'] ?? '') ?>">
      </form>

      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="<?= esc(url('/cart.php')) ?>">Cart</a></li>
        <?php if (!$u): ?>
          <li class="nav-item"><a class="nav-link" href="<?= esc(url('/login.php')) ?>">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm mt-1 ms-2" href="<?= esc(url('/register.php')) ?>">Register</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?= esc(url('/dashboard.php')) ?>">Dashboard</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown"><?= esc($u['name']) ?></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= esc(url('/profile.php')) ?>">Profile</a></li>
              <li><a class="dropdown-item" href="<?= esc(url('/change_password.php')) ?>">Change password</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?= esc(url('/logout.php')) ?>">Logout</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
<?php if ($f): ?>
  <div class="alert alert-<?= esc($f['type']) ?>"><?= esc($f['msg']) ?></div>
<?php endif; ?>
