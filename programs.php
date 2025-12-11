<?php require_once __DIR__.'/includes/header.php'; ?>
<h2>Programs</h2>
<div class="row">
  <?php
  require_once __DIR__.'/includes/db.php';
  $stmt = $pdo->query('SELECT * FROM programs ORDER BY id DESC');
  while ($p = $stmt->fetch()): ?>
    <div class="col-md-4 mb-3">
      <div class="card h-100">
        <img src="<?= BASE_URL ?>/assets/images/placeholder.jpg" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
          <p class="card-text"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
          <div class="mt-auto">
            <a href="#" class="btn btn-primary">Join / Apply</a>
          </div>
        </div>
      </div>
    </div>
  <?php endwhile; ?>
</div>
<?php require_once __DIR__.'/includes/footer.php'; ?>
