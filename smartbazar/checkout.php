<?php
require_once __DIR__ . '/includes/header.php';
$u = require_login();
require_active($u);

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    set_flash('warning', 'Cart is empty.');
    redirect('/cart.php');
}

$ids = array_keys($cart);
$in = implode(',', array_fill(0, count($ids), '?'));
$stmt = db()->prepare("SELECT p.id,p.name,p.price,p.stock,p.seller_id,u.status AS seller_status
                       FROM products p JOIN users u ON u.id=p.seller_id
                       WHERE p.id IN ($in) AND p.is_active=1");
$stmt->execute($ids);
$prods = $stmt->fetchAll();
$map = [];
foreach ($prods as $p) $map[$p['id']] = $p;

$items = [];
$total = 0.0;
foreach ($cart as $pid => $qty) {
    if (!isset($map[$pid])) continue;
    $p = $map[$pid];
    if ($p['seller_status'] !== 'active') continue;
    $qty = min($qty, (int)$p['stock']);
    $sub = $qty * (float)$p['price'];
    $total += $sub;
    $items[] = ['p'=>$p,'qty'=>$qty,'sub'=>$sub];
}

if (!$items) {
    set_flash('warning', 'No valid items found in cart.');
    redirect('/cart.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $ship = trim($_POST['shipping_address'] ?? $u['address'] ?? '');
    $pm = $_POST['payment_method'] ?? 'COD';
    if ($ship === '') {
        set_flash('danger', 'Shipping address is required.');
        redirect('/checkout.php');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO orders(user_id, total_amount, shipping_address, payment_method, status) VALUES(?,?,?,?, 'pending')");
        $stmt->execute([$u['id'], $total, $ship, $pm]);
        $orderId = (int)$pdo->lastInsertId();

        $itemStmt = $pdo->prepare("INSERT INTO order_items(order_id, product_id, seller_id, quantity, unit_price, status) VALUES(?,?,?,?,?, 'pending')");
        $stockStmt = $pdo->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");
        foreach ($items as $it) {
            $p = $it['p'];
            $itemStmt->execute([$orderId, $p['id'], $p['seller_id'], $it['qty'], $p['price']]);
            $stockStmt->execute([$it['qty'], $p['id'], $it['qty']]);
        }

        $tStmt = $pdo->prepare("INSERT INTO transactions(order_id, amount, status) VALUES(?, ?, 'unpaid')");
        $tStmt->execute([$orderId, $total]);

        $pdo->commit();
        unset($_SESSION['cart']);
        set_flash('success', 'Order placed successfully!');
        redirect('/customer/orders.php');
    } catch (Exception $e) {
        $pdo->rollBack();
        set_flash('danger', 'Checkout failed: ' . $e->getMessage());
        redirect('/checkout.php');
    }
}
?>

<h3>Checkout</h3>
<div class="row g-3">
  <div class="col-lg-7">
    <div class="card p-3">
      <h5 class="mb-3">Shipping</h5>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= esc(csrf_token()) ?>">
        <div class="mb-2">
          <label class="form-label">Shipping address</label>
          <textarea class="form-control" name="shipping_address" rows="3" required><?= esc($u['address'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Payment method</label>
          <select class="form-select" name="payment_method">
            <option value="COD">Cash on Delivery (COD)</option>
          </select>
        </div>
        <button class="btn btn-primary">Place order</button>
      </form>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card p-3">
      <h5 class="mb-3">Order summary</h5>
      <ul class="list-group">
        <?php foreach ($items as $it): ?>
          <li class="list-group-item d-flex justify-content-between">
            <div><?= esc($it['p']['name']) ?> <span class="text-muted">x<?= (int)$it['qty'] ?></span></div>
            <div>৳ <?= esc(money((float)$it['sub'])) ?></div>
          </li>
        <?php endforeach; ?>
        <li class="list-group-item d-flex justify-content-between fw-semibold">
          <div>Total</div>
          <div>৳ <?= esc(money($total)) ?></div>
        </li>
      </ul>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
