<?php
require __DIR__.'/includes/auth.php';
$err = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $email = trim($_POST['email'] ?? '');
  $pass  = $_POST['password'] ?? '';
  $stmt = db()->prepare('SELECT * FROM users WHERE email = ?');
  $stmt->execute([$email]);
  $u = $stmt->fetch();
  if ($u && $u['password_hash'] && password_verify($pass, $u['password_hash'])) {
    if (!$u['is_verified']) {
      $_SESSION['pending_user_id'] = (int)$u['id'];
      header('Location: verify.php'); exit;
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$u['id'];
    header('Location: index.php'); exit;
  }
  $err = 'Invalid email or password.';
}

// Build Google OAuth URL
$googleUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
  'client_id'     => GOOGLE_CLIENT_ID,
  'redirect_uri'  => GOOGLE_REDIRECT_URI,
  'response_type' => 'code',
  'scope'         => 'openid email profile',
  'access_type'   => 'online',
  'prompt'        => 'select_account',
]);
$pageTitle="Login"; require __DIR__.'/includes/header.php';
?>
<form class="form" method="post">
  <h2>Welcome back</h2>
  <?php if($err): ?><div class="error"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="field"><label>Email</label><input type="email" name="email" required></div>
  <div class="field"><label>Password</label><input type="password" name="password" required></div>
  <button class="btn btn-primary" type="submit">Login</button>

  <div class="divider">or</div>
  <a class="btn btn-google" href="<?= htmlspecialchars($googleUrl) ?>">
    <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.6 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3 0 5.8 1.1 7.9 3l5.7-5.7C34.1 6.5 29.3 4.5 24 4.5 13.2 4.5 4.5 13.2 4.5 24S13.2 43.5 24 43.5 43.5 34.8 43.5 24c0-1.2-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 13 24 13c3 0 5.8 1.1 7.9 3l5.7-5.7C34.1 6.5 29.3 4.5 24 4.5 16.3 4.5 9.7 8.9 6.3 14.7z"/><path fill="#4CAF50" d="M24 43.5c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 34.6 26.7 35.5 24 35.5c-5.3 0-9.7-3.4-11.3-8L6.1 32.5C9.5 38.6 16.2 43.5 24 43.5z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.3-2.3 4.3-4.1 5.6l6.2 5.2C40.8 36.5 43.5 30.7 43.5 24c0-1.2-.1-2.4 .1-3.5z"/></svg>
    Login with Google
  </a>

  <p style="margin-top:12px">No account? <a href="signup.php">Sign up</a></p>
</form>
<?php require __DIR__.'/includes/footer.php'; ?>
