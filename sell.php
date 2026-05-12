<?php
require __DIR__.'/includes/auth.php';
$u = require_login();

// Gate: only PREMIUM (Reseller) members may sell
if (!can_sell($u)) {
  flash('Only PREMIUM (Reseller) members can list products.');
  header('Location: membership.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $name  = trim($_POST['name'] ?? '');
  $desc  = trim($_POST['description'] ?? '');
  $price = (float)($_POST['price'] ?? 0);
  if ($name && $desc && $price > 0) {
    $stmt = db()->prepare('INSERT INTO products (seller_id, name, description, price, image_url) VALUES (?,?,?,?,?)');
    $stmt->execute([$u['id'], $name, $desc, $price, 'assets/img/logo.png']);
    flash('Product listed!');
    header('Location: samples.php'); exit;
  }
}
$pageTitle="Sell"; require __DIR__.'/includes/header.php';
?>
<form class="form" method="post">
  <h2>List a new product</h2>
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="field"><label>Name</label><input type="text" name="name" required></div>
  <div class="field"><label>Description</label><textarea name="description" rows="3" required></textarea></div>
  <div class="field"><label>Price (USD)</label><input type="number" step="0.01" min="0.01" name="price" required></div>
  <button class="btn btn-primary">Publish</button>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>
