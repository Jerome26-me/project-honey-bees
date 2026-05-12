<?php
$pageTitle="Reviews";
require __DIR__.'/includes/header.php';
$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $u) {
  csrf_check();
  $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
  $comment = trim($_POST['comment'] ?? '');
  if ($comment !== '') {
    $stmt = db()->prepare('INSERT INTO reviews (user_id, rating, comment) VALUES (?,?,?)');
    $stmt->execute([$u['id'], $rating, $comment]);
    flash('Thanks for your review!');
    header('Location: reviews.php'); exit;
  }
}
$rows = db()->query('SELECT r.*, u.email FROM reviews r JOIN users u ON u.id=r.user_id ORDER BY r.id DESC')->fetchAll();
?>
<h1>Customer Reviews</h1>

<?php if ($u): ?>
<form class="form" method="post">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <h2>Leave a review</h2>
  <div class="field"><label>Rating</label>
    <select name="rating">
      <?php for($i=5;$i>=1;$i--) echo "<option value='$i'>$i ★</option>"; ?>
    </select>
  </div>
  <div class="field"><label>Comment</label><textarea name="comment" rows="3" required></textarea></div>
  <button class="btn btn-primary">Post Review</button>
</form>
<?php else: ?>
  <p><a href="login.php">Login</a> to leave a review.</p>
<?php endif; ?>

<div class="grid">
<?php foreach ($rows as $r): ?>
  <div class="card">
    <strong><?= str_repeat('★',(int)$r['rating']) ?></strong>
    <p><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
    <small><?= htmlspecialchars($r['email']) ?> · <?= htmlspecialchars($r['created_at']) ?></small>
  </div>
<?php endforeach; ?>
<?php if (!$rows): ?><p>No reviews yet — be the first!</p><?php endif; ?>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
