<?php
require __DIR__.'/includes/auth.php';
$err = null;
$pid = $_SESSION['pending_user_id'] ?? null;
if (!$pid) { header('Location: signup.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $code = trim($_POST['code'] ?? '');
  $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND verify_code = ? AND verify_expires > NOW()');
  $stmt->execute([$pid, $code]);
  $u = $stmt->fetch();
  if ($u) {
    db()->prepare('UPDATE users SET is_verified=1, verify_code=NULL, verify_expires=NULL WHERE id=?')->execute([$pid]);
    unset($_SESSION['pending_user_id']);
    $_SESSION['user_id'] = (int)$u['id'];
    flash('Email verified — welcome aboard!');
    header('Location: membership.php'); exit;
  } else {
    $err = 'Invalid or expired code.';
  }
}
$pageTitle="Verify"; require __DIR__.'/includes/header.php';
?>
<form class="form" method="post">
  <h2>Enter your verification code</h2>
  <?php if($err): ?><div class="error"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="field"><label>6-digit code</label><input type="text" name="code" pattern="\d{6}" required></div>
  <button class="btn btn-primary">Verify</button>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>
