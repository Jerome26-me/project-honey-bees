<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

function current_user(): ?array {
  if (empty($_SESSION['user_id'])) return null;
  $stmt = db()->prepare('SELECT * FROM users WHERE id = ?');
  $stmt->execute([$_SESSION['user_id']]);
  $u = $stmt->fetch();
  return $u ?: null;
}

function require_login(): array {
  $u = current_user();
  if (!$u) { header('Location: login.php'); exit; }
  return $u;
}

function tier_discount(string $tier): float {
  // STANDARD = 10% discount on all orders
  if ($tier === 'STANDARD') return 0.10;
  if ($tier === 'PREMIUM')  return 0.15; // resellers also get a discount
  return 0.0;
}

function can_sell(?array $user): bool {
  return $user && $user['membership'] === 'PREMIUM';
}

function gen_code(int $len = 6): string {
  $s = '';
  for ($i = 0; $i < $len; $i++) $s .= random_int(0, 9);
  return $s;
}

function gen_invite(): string {
  return strtoupper(bin2hex(random_bytes(4)));
}

function csrf_token(): string {
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
  return $_SESSION['csrf'];
}

function csrf_check(): void {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(400);
    exit('Invalid CSRF token');
  }
}

function flash(?string $msg = null): ?string {
  if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
  $m = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  return $m;
}
