<?php
require __DIR__.'/includes/auth.php';
$u = require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $tier = $_POST['tier'] ?? 'BASIC';
  if (!array_key_exists($tier, TIER_FEES)) { http_response_code(400); exit('Bad tier'); }
  // In production, charge TIER_FEES[$tier] via Stripe/PayPal here.
  db()->prepare('UPDATE users SET membership=? WHERE id=?')->execute([$tier, $u['id']]);
  flash("Membership upgraded to $tier.");
  header('Location: membership.php'); exit;
}

$pageTitle="Membership"; require __DIR__.'/includes/header.php';
?>
<h1>Choose your Membership</h1>
<p>You are currently on the <strong><?= $u['membership'] ?></strong> tier. Your invite code: <code><?= htmlspecialchars($u['invite_code']) ?></code></p>

<div class="tiers">
  <?php
    $defs = [
      'BASIC'    => ['Standard buyer','Order any product','No discount'],
      'STANDARD' => ['Everything in Basic','10% discount on all orders','Priority support'],
      'PREMIUM'  => ['Everything in Standard','Reseller status — list your own products','Invite system: extra discounts when friends sign up'],
    ];
    foreach (TIER_FEES as $tier => $fee):
      $cls = strtolower($tier);
  ?>
    <div class="tier <?= $cls ?>">
      <h3><?= $tier ?></h3>
      <div class="fee">$<?= $fee ?><span style="font-size:.9rem;color:var(--muted)">/mo</span></div>
      <ul><?php foreach ($defs[$tier] as $b) echo '<li>'.htmlspecialchars($b).'</li>'; ?></ul>
      <form method="post">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <input type="hidden" name="tier" value="<?= $tier ?>">
        <button class="btn btn-primary" <?= $u['membership']===$tier?'disabled':'' ?>>
          <?= $u['membership']===$tier ? 'Current Plan' : 'Choose '.$tier ?>
        </button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
