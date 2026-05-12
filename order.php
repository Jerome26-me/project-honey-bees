<?php
require __DIR__.'/includes/auth.php';
$u = require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: samples.php'); exit; }
csrf_check();

$pid = (int)($_POST['product_id'] ?? 0);
$qty = max(1, (int)($_POST['quantity'] ?? 1));

$stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$pid]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); exit('Product not found'); }

$subtotal  = $p['price'] * $qty;
$discount  = $subtotal * tier_discount($u['membership']);
$total     = $subtotal - $discount;

$stmt = db()->prepare('INSERT INTO orders (user_id, product_id, quantity, subtotal, discount, total) VALUES (?,?,?,?,?,?)');
$stmt->execute([$u['id'], $pid, $qty, $subtotal, $discount, $total]);

flash(sprintf('Order placed! Subtotal $%.2f − Discount $%.2f = Total $%.2f', $subtotal, $discount, $total));
header('Location: samples.php');
