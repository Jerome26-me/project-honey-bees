<?php
$pageTitle="Samples";
require __DIR__.'/includes/header.php';
$products = db()->query('SELECT * FROM products ORDER BY id')->fetchAll();
$u = current_user();
?>
<div class="row" style="justify-content:space-between;flex-wrap:wrap">
  <h1>Product Samples</h1>
  <?php if (can_sell($u)): ?>
    <!-- Sell button shown only for PREMIUM (Reseller) members -->
    <a href="sell.php" class="btn btn-primary">+ Sell a Product</a>
  <?php endif; ?>
</div>

<div class="grid">
<?php foreach ($products as $p): ?>
  <div class="card">
    <img src="<?= htmlspecialchars($p['image_url'] ?: 'assets/img/logo.png') ?>" alt="<?= htmlspecialchars($p['name']) ?>">
    <h3><?= htmlspecialchars($p['name']) ?></h3>
    <p><?= htmlspecialchars($p['description']) ?></p>
    <p class="price">$<?= number_format($p['price'],2) ?></p>
    <?php if ($u): ?>
      <form method="post" action="order.php">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
        <button class="btn btn-primary" type="submit">Order</button>
      </form>
    <?php else: ?>
      <a href="login.php" class="btn btn-ghost">Login to order</a>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
