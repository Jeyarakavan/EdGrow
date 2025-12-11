<?php require_once __DIR__.'/includes/header.php'; ?>

<div class="hero text-center mb-4">
  <div class="container">
    <h1 class="display-5">Empowering children through education and care</h1>
    <p class="lead">Scholarships, preschools, and skill development programs for thriving communities.</p>
    <a class="btn btn-light btn-lg me-2" href="<?= BASE_URL ?>/donate.php">Donate</a>
    <a class="btn btn-outline-light btn-lg" href="<?= BASE_URL ?>/programs.php">Join a Program</a>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <h3>Our Programs</h3>
    <div class="row">
      <?php
      require_once __DIR__.'/includes/db.php';
      $stmt = $pdo->query('SELECT * FROM programs ORDER BY id DESC LIMIT 6');
      $programs = $stmt->fetchAll();
      foreach ($programs as $p): ?>
        <div class="col-md-6 mb-3">
          <div class="card program-card">
            <img src="<?= BASE_URL ?>/assets/images/placeholder.jpg" class="card-img-top" alt="<?= htmlspecialchars($p['title']) ?>">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($p['title']) ?></h5>
              <p class="card-text"><?= htmlspecialchars(substr($p['description'],0,120)) ?>...</p>
              <a href="<?= BASE_URL ?>/programs.php" class="btn btn-sm btn-primary">Join / Apply</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="col-md-4">
    <h3>Success Stories</h3>
    <div id="carouselTestimonials" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <?php
        $stmt = $pdo->query('SELECT * FROM testimonials ORDER BY id DESC LIMIT 5');
        $i = 0;
        while ($t = $stmt->fetch()): ?>
          <div class="carousel-item <?= $i==0? 'active':'' ?>">
            <div class="testimonial p-3">
              <p><?= htmlspecialchars($t['message']) ?></p>
              <small class="text-muted">— <?= htmlspecialchars($t['name']) ?></small>
            </div>
          </div>
        <?php $i++; endwhile; ?>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselTestimonials" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselTestimonials" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <div class="mt-4 p-3 bg-white shadow-sm">
      <h5>Join Our Newsletter</h5>
      <form action="<?= BASE_URL ?>/subscribe.php" method="post">
        <div class="mb-2">
          <input type="email" name="email" class="form-control" placeholder="Your email" required>
        </div>
        <button class="btn btn-primary btn-sm">Subscribe</button>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>
