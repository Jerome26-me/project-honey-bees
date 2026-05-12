<?php
require_once __DIR__ . '/auth.php';
$u = current_user();
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? SITE_NAME) ?> — <?= SITE_NAME ?></title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="icon" type="image/png" href="assets/img/logo.png">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="brand" href="index.php">
      <img src="assets/img/logo.png" alt="<?= SITE_NAME ?> logo">
      <span><?= SITE_NAME ?></span>
    </a>
    <nav class="main-nav">
      <a href="index.php">HOME</a>
      <a href="services.php">SERVICES</a>
      <a href="about.php">ABOUT</a>
      <a href="samples.php">SAMPLES</a>
      <a href="reviews.php">REVIEWS</a>
    </nav>
    <div class="auth-actions">
      <?php if ($u): ?>
        <span class="badge tier-<?= strtolower($u['membership']) ?>"><?= $u['membership'] ?></span>
        <a href="membership.php">Membership</a>
        <a href="logout.php" class="btn btn-ghost">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-ghost">Login</a>
        <a href="signup.php" class="btn btn-primary">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="container main">
<?php if ($f = flash()): ?><div class="flash"><?= htmlspecialchars($f) ?></div><?php endif; ?>
