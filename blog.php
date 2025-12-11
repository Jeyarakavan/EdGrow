<?php require_once __DIR__.'/includes/header.php'; ?>
<h2>Blog</h2>
<div class="list-group">
  <?php
  require_once __DIR__.'/includes/db.php';
  $stmt = $pdo->query('SELECT * FROM posts ORDER BY created_at DESC');
  while ($post = $stmt->fetch()): ?>
    <a href="#" class="list-group-item list-group-item-action">
      <div class="d-flex w-100 justify-content-between">
        <h5 class="mb-1"><?= htmlspecialchars($post['title']) ?></h5>
        <small><?= htmlspecialchars($post['created_at']) ?></small>
      </div>
      <p class="mb-1"><?= htmlspecialchars(substr($post['content'],0,150)) ?>...</p>
    </a>
  <?php endwhile; ?>
</div>
<?php require_once __DIR__.'/includes/footer.php'; ?>
