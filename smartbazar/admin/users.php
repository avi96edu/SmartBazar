<?php
require_once __DIR__ . '/../includes/header.php';
$u = require_role('admin');

$action = $_GET['action'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if ($action && $id) {
    if ($action === 'approve') {
        db()->prepare("UPDATE users SET status='active' WHERE id=? AND role IN ('seller','customer')")->execute([$id]);
        set_flash('success', 'User approved.');
    } elseif ($action === 'ban') {
        db()->prepare("UPDATE users SET status='banned' WHERE id=? AND role IN ('seller','customer')")->execute([$id]);
        set_flash('info', 'User banned.');
    } elseif ($action === 'unban') {
        db()->prepare("UPDATE users SET status='active' WHERE id=? AND role IN ('seller','customer')")->execute([$id]);
        set_flash('success', 'User re-activated.');
    } elseif ($action === 'delete') {
        db()->prepare("UPDATE users SET status='deleted' WHERE id=? AND role IN ('seller','customer')")->execute([$id]);
        set_flash('info', 'User deleted (soft).');
    }
    redirect('/admin/users.php');
}

$role = $_GET['role'] ?? 'all';
$where = "role IN ('seller','customer')";
$params = [];
if (in_array($role, ['seller','customer'], true)) {
    $where .= " AND role=?";
    $params[] = $role;
}

$stmt = db()->prepare("SELECT id,name,email,role,status,created_at FROM users WHERE $where ORDER BY created_at DESC LIMIT 200");
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="mb-0">Users (Seller/Customer)</h3>
  <div>
    <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/admin/users.php?role=all')) ?>">All</a>
    <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/admin/users.php?role=seller')) ?>">Sellers</a>
    <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/admin/users.php?role=customer')) ?>">Customers</a>
  </div>
</div>

<div class="table-responsive">
<table class="table align-middle">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($users as $x): ?>
      <tr>
        <td><?= (int)$x['id'] ?></td>
        <td><?= esc($x['name']) ?></td>
        <td><?= esc($x['email']) ?></td>
        <td><span class="badge text-bg-light"><?= esc($x['role']) ?></span></td>
        <td><span class="badge text-bg-secondary badge-status"><?= esc($x['status']) ?></span></td>
        <td class="small text-muted"><?= esc($x['created_at']) ?></td>
        <td class="text-end">
          <?php if ($x['status'] === 'pending'): ?>
            <a class="btn btn-sm btn-success" href="<?= esc(url('/admin/users.php?action=approve&id=' . (int)$x['id'])) ?>">Approve</a>
          <?php endif; ?>
          <?php if ($x['status'] !== 'banned' && $x['status'] !== 'deleted'): ?>
            <a class="btn btn-sm btn-outline-danger" href="<?= esc(url('/admin/users.php?action=ban&id=' . (int)$x['id'])) ?>" onclick="return confirm('Ban this user?')">Ban</a>
          <?php endif; ?>
          <?php if ($x['status'] === 'banned'): ?>
            <a class="btn btn-sm btn-outline-primary" href="<?= esc(url('/admin/users.php?action=unban&id=' . (int)$x['id'])) ?>">Unban</a>
          <?php endif; ?>
          <a class="btn btn-sm btn-outline-secondary" href="<?= esc(url('/admin/user_view.php?id=' . (int)$x['id'])) ?>">Monitor</a>
          <a class="btn btn-sm btn-outline-dark" href="<?= esc(url('/admin/users.php?action=delete&id=' . (int)$x['id'])) ?>" onclick="return confirm('Delete this user?')">Remove</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
