<?php
require __DIR__.'/includes/auth.php';

$code = $_GET['code'] ?? null;
if (!$code) { header('Location: login.php'); exit; }

// Exchange code for token
$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => http_build_query([
    'code'          => $code,
    'client_id'     => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'grant_type'    => 'authorization_code',
  ]),
]);
$tok = json_decode(curl_exec($ch), true);
curl_close($ch);

if (empty($tok['access_token'])) { flash('Google login failed.'); header('Location: login.php'); exit; }

// Fetch profile
$ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $tok['access_token']],
]);
$profile = json_decode(curl_exec($ch), true);
curl_close($ch);

if (empty($profile['email'])) { flash('Could not read Google profile.'); header('Location: login.php'); exit; }

$email = $profile['email'];
$gid   = $profile['sub'];

$stmt = db()->prepare('SELECT * FROM users WHERE google_id = ? OR email = ?');
$stmt->execute([$gid, $email]);
$u = $stmt->fetch();

if ($u) {
  if (!$u['google_id']) {
    db()->prepare('UPDATE users SET google_id=?, is_verified=1 WHERE id=?')->execute([$gid, $u['id']]);
  }
  $uid = (int)$u['id'];
} else {
  $stmt = db()->prepare('INSERT INTO users (email, contact, google_id, invite_code, is_verified) VALUES (?,?,?,?,1)');
  $stmt->execute([$email, $profile['name'] ?? '', $gid, gen_invite()]);
  $uid = (int)db()->lastInsertId();
}

session_regenerate_id(true);
$_SESSION['user_id'] = $uid;
header('Location: index.php');
