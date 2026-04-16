<?php
require_once __DIR__ . '/includes/header.php';

$cart = $_SESSION['cart'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    if (isset($_POST['update'])) {
        foreach ($cart as $pid => $qty) {
            $newQty = max(0, (int)($_POST['qty'][$pid] ?? $qty));
            if ($newQty === 0) unset($cart[$pid]);
            else $cart[$pid] = $newQty;
        }
        $_SESSION['cart'] = $cart;
        set_flash('success', 'Cart updated.');
        redirect('/cart.php');
    }
    if (isset($_POST['clear'])) {
        unset($_SESSION['cart']);
        set_flash('info', 'Cart cleared.');
        redirect('/cart.php');
    }
}

$items = [];
$total = 0.0;
if ($cart) {
    $ids = array_keys($cart);
    $in = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT id, name, price, stock, image_path FROM products WHERE id IN ($in) AND is_active=1");
    $stmt->execute($ids);
    $prods = $stmt->fetchAll();
    $map = [];
    foreach ($prods as $p) $map[$p['id']] = $p;

    foreach ($cart as $pid => $qty) {
        if (!isset($map[$pid])) continue;
        $p = $map[$pid];
        $qty = min($qty, (int)$p['stock']);
        $sub = $qty * (float)$p['price'];
        $total += $sub;
        $items[] = ['p' => $p, 'qty' => $qty, 'sub' => $sub];
    }
}
?>

<h3>Cart</h3>

<?php if (!$items): ?>
  <div class="alert alert-info">Your cart is empty.</div>
  <a class="btn btn-primary" href="<?= esc(url('/index.php')) ?>">Continue shopping</a>
<?php else: ?>
<form method="post">
  <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Product</th><th>Price</th><th style="width:120px">Qty</th><th>Subtotal</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): $p=$it['p']; ?>
          <tr>
            <td>
              <div class="d-flex gap-2 align-items-center">
                <img src="<?= esc($p['image_path'] ? url($p['image_path']) : url('/assets/placeholder.png')) ?>" style="width:56px;height:56px;object-fit:cover" class="rounded border" alt="">
                <a href="<?= esc(url('/product.php?id=' . (int)$p['id'])) ?>"><?= esc($p['name']) ?></a>
              </div>
            </td>
            <td>৳ <?= esc(money((float)$p['price'])) ?></td>
            <td><input class="form-control" type="number" min="0" name="qty[<?= (int)$p['id'] ?>]" value="<?= (int)$it['qty'] ?>"></td>
            <td>৳ <?= esc(money((float)$it['sub'])) ?></td>
            <td><a class="btn btn-sm btn-outline-danger" href="<?= esc(url('/cart_remove.php?id=' . (int)$p['id'])) ?>">Remove</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center">
    <div class="fw-semibold fs-5">Total: ৳ <?= esc(money($total)) ?></div>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-secondary" name="update" value="1">Update</button>
      <button class="btn btn-outline-danger" name="clear" value="1">Clear</button>
      <a class="btn btn-primary" href="<?= esc(url('/checkout.php')) ?>">Checkout</a>
    </div>
  </div>
</form>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
