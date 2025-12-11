<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
// load resources from data file
$resourcesFile = __DIR__."/data/resources.json";
$resources = [];
if (file_exists($resourcesFile)) {
    $json = file_get_contents($resourcesFile);
    $resources = json_decode($json, true) ?: [];
}
?>

<div class="container my-5">
  <div class="resources-main">
    <h1 class="mb-2">Your Encyclopedia of Educational Resources</h1>
    <p class="lead">Encyclopedia of various educational resources like question papers, textbooks, practice handouts, short notes for students.</p>

    <section class="mb-4 text-center">
      <h5>Grades and Resources</h5>
      <p>Explore a growing collection of academic content tailored to your success</p>
      <div class="resources-grades">
        <?php for ($g = 1; $g <= 12; $g++): ?>
          <div class="grade-pill">Grade <?=str_pad($g,2,'0',STR_PAD_LEFT)?></div>
        <?php endfor; ?>
        <div class="grade-pill">Advanced Level</div>
      </div>
    </section>

    <!-- Advanced Level -->
    <section class="resource-section">
      <div class="section-header mb-2">
        <h4>Advanced Level</h4>
        <a href="#" class="btn btn-link">View All</a>
      </div>
      <div class="resource-cards">
        <?php foreach ($resources as $res): if (strpos($res['grade'], '12') !== false): ?>
          <div class="resource-card card">
            <div class="card-body">
              <h5 class="card-title"><?=htmlspecialchars($res['title'])?></h5>
              <div class="meta"><?=htmlspecialchars($res['grade'])?> · <?=htmlspecialchars($res['medium'] ?? '')?> · <?=htmlspecialchars($res['term'] ?? '')?> · <?=htmlspecialchars($res['year'] ?? '')?></div>
              <p class="mb-1"><strong><?=htmlspecialchars($res['type'] ?? '')?></strong></p>
              <?php if (!empty($res['file'])): ?>
                <a class="btn btn-sm btn-primary me-2" href="assets/resources/<?=rawurlencode($res['file'])?>" target="_blank" download>Download</a>
                <a class="btn btn-sm btn-outline-primary" href="assets/resources/<?=rawurlencode($res['file'])?>" target="_blank">View</a>
              <?php else: ?>
                <span class="text-muted">Scheme / Paper available (file not uploaded)</span>
              <?php endif; ?>
            </div>
          </div>
        <?php endif; endforeach; ?>
      </div>
    </section>

    <!-- Ordinary Level -->
    <section class="resource-section">
      <div class="section-header mb-2">
        <h4>Ordinary Level</h4>
        <a href="#" class="btn btn-link">View All</a>
      </div>
      <div class="resource-cards">
        <?php foreach ($resources as $res): if (strpos($res['grade'], '11') !== false || strpos($res['grade'], '11') !== false): ?>
          <div class="resource-card card">
            <div class="card-body">
              <h5 class="card-title"><?=htmlspecialchars($res['title'])?></h5>
              <div class="meta"><?=htmlspecialchars($res['grade'])?> · <?=htmlspecialchars($res['medium'] ?? '')?> · <?=htmlspecialchars($res['term'] ?? '')?> · <?=htmlspecialchars($res['year'] ?? '')?></div>
              <p class="mb-1"><strong><?=htmlspecialchars($res['type'] ?? '')?></strong></p>
            </div>
          </div>
        <?php endif; endforeach; ?>
      </div>
    </section>

    <!-- Scholarship -->
    <section class="resource-section">
      <div class="section-header mb-2">
        <h4>Scholarship</h4>
        <a href="#" class="btn btn-link">View All</a>
      </div>
      <div class="resource-cards">
        <?php foreach ($resources as $res): if (strpos($res['grade'], '05') !== false): ?>
          <div class="resource-card card">
            <div class="card-body">
              <h5 class="card-title"><?=htmlspecialchars($res['title'])?></h5>
              <div class="meta"><?=htmlspecialchars($res['grade'])?> · <?=htmlspecialchars($res['medium'] ?? '')?> · <?=htmlspecialchars($res['term'] ?? '')?> · <?=htmlspecialchars($res['year'] ?? '')?></div>
            </div>
          </div>
        <?php endif; endforeach; ?>
      </div>
    </section>

    <!-- Recently uploaded -->
    <section class="resource-section">
      <div class="section-header mb-2">
        <h4>Recently uploaded</h4>
        <a href="#" class="btn btn-link">View All</a>
      </div>
      <div class="resource-cards">
        <?php foreach (array_reverse($resources) as $res): ?>
          <div class="resource-card card">
            <div class="card-body">
              <h5 class="card-title"><?=htmlspecialchars($res['title'])?></h5>
              <div class="meta"><?=htmlspecialchars($res['grade'])?> · <?=htmlspecialchars($res['medium'] ?? '')?> · <?=htmlspecialchars($res['term'] ?? '')?> · <?=htmlspecialchars($res['year'] ?? '')?></div>
              <p class="mb-1"><strong><?=htmlspecialchars($res['type'] ?? '')?></strong></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="mb-5">
      <h4>Need Help? Contact us</h4>
      <form method="post" action="contact_submit.php">
        <div class="row">
          <div class="col-md-6 mb-3"><input class="form-control" name="first_name" placeholder="First Name" required></div>
          <div class="col-md-6 mb-3"><input class="form-control" name="last_name" placeholder="Last Name"></div>
          <div class="col-md-6 mb-3"><input class="form-control" name="phone" placeholder="Phone"></div>
          <div class="col-md-6 mb-3"><input type="email" class="form-control" name="email" placeholder="Email Address" required></div>
          <div class="col-12 mb-3"><textarea class="form-control" name="message" rows="4" placeholder="Message"></textarea></div>
        </div>
        <button class="btn btn-primary">Send Message</button>
      </form>
    </section>
  </div>

</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>