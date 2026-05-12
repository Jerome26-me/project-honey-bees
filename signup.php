<?php
require __DIR__.'/includes/auth.php';
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $email   = trim($_POST['email'] ?? '');
  $contact = trim($_POST['contact'] ?? '');
  $pass    = $_POST['password'] ?? '';
  $method  = $_POST['verify_method'] ?? 'EMAIL';

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Please enter a valid email.';
  elseif (strlen($pass) < 6) $err = 'Password must be at least 6 characters.';
  elseif (!in_array($method, ['EMAIL','PHONE'], true)) $err = 'Choose a verification method.';
  elseif ($contact === '') $err = 'Contact info is required.';
  else {
    $check = db()->prepare('SELECT id FROM users WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) { $err = 'Email already registered.'; }
    else {
      $code = gen_code();
      $stmt = db()->prepare('INSERT INTO users (email, contact, password_hash, invite_code, verify_method, verify_code, verify_expires) VALUES (?,?,?,?,?,?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))');
      $stmt->execute([$email, $contact, password_hash($pass, PASSWORD_DEFAULT), gen_invite(), $method, $code]);
      $_SESSION['pending_user_id'] = (int)db()->lastInsertId();

      // === DEMO DELIVERY ===
      // In production, send via SMTP (PHPMailer) or SMS API (Twilio).
      // For local testing we just flash the code so you can copy it.
      flash("Verification code sent via $method: $code");
      header('Location: verify.php'); exit;
    }
  }
}
$pageTitle="Sign Up"; require __DIR__.'/includes/header.php';
?>
<form class="form" method="post" autocomplete="off">
  <h2>Create your account</h2>
  <?php if($err): ?><div class="error"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="field"><label>Email</label><input type="email" name="email" required></div>
  <div class="field"><label>Contact Info (phone / address)</label><input type="text" name="contact" required></div>
  <div class="field"><label>Password</label><input type="password" name="password" minlength="6" required></div>
  <div class="field"><label>Verify by</label>
    <select name="verify_method">
      <option value="EMAIL">Email</option>
      <option value="PHONE">Phone (SMS)</option>
    </select>
  </div>
  <button class="btn btn-primary" type="submit">Create Account</button>
  <p style="margin-top:12px">Already have an account? <a href="login.php">Login</a></p>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>
