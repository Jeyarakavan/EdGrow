<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
$resourcesFile = __DIR__."/data/resources.json";
$resources = [];
if (file_exists($resourcesFile)) {
    $resources = json_decode(file_get_contents($resourcesFile), true) ?: [];
}
// filter only exam papers
$papers = array_values(array_filter($resources, function($r){
    return (strcasecmp($r['type'] ?? '', 'Exam Paper') === 0);
}));
?>

<div class="container my-5">
  <div class="resources-main">
    <h1 class="mb-3">Past Papers</h1>
    <p class="lead">All past exam papers available for download and viewing. Use filters or search to find a paper.</p>

    <div class="row">
      <div class="col-lg-3">
        <div class="card p-3 mb-3">
          <h6>Filter by Grade</h6>
          <form method="get" class="d-flex flex-column">
            <input type="search" name="q" class="form-control mb-2" placeholder="Search title..." value="<?=htmlspecialchars($_GET['q'] ?? '')?>">
            <div class="d-flex flex-column">
            <?php for ($g=1;$g<=12;$g++): ?>
              <button type="submit" name="grade" value="Grade <?=str_pad($g,2,'0',STR_PAD_LEFT)?>" class="btn btn-sm btn-outline-secondary mb-1 text-start">Grade <?=str_pad($g,2,'0',STR_PAD_LEFT)?></button>
            <?php endfor; ?>
            <button type="submit" name="grade" value="Grade 05" class="btn btn-sm btn-outline-secondary mb-1 text-start">Scholarship (Grade 05)</button>
            <button type="submit" name="grade" value="Grade 11" class="btn btn-sm btn-outline-secondary mb-1 text-start">O/L (Grade 11)</button>
            <button type="submit" name="grade" value="Grade 12" class="btn btn-sm btn-outline-secondary mb-1 text-start">A/L (Grade 12)</button>
          </div>
          </form>
        </div>
        <div class="card p-3">
          <h6>Filter by Medium</h6>
          <form method="get">
            <input type="hidden" name="q" value="<?=htmlspecialchars($_GET['q'] ?? '')?>">
            <button type="submit" name="medium" value="English" class="btn btn-sm btn-outline-secondary mb-1 text-start">English</button>
            <button type="submit" name="medium" value="Tamil" class="btn btn-sm btn-outline-secondary mb-1 text-start">Tamil</button>
          </form>
        </div>
      </div>

      <div class="col-lg-9">
        <div class="resource-cards">
          <?php if (empty($papers)): ?>
            <div class="alert alert-info">No past papers uploaded yet.</div>
          <?php else:
            foreach ($papers as $p):
              // apply optional filters and search
              $show = true;
              if (!empty($_GET['grade']) && stripos($p['grade'] ?? '', $_GET['grade']) === false) $show = false;
              if (!empty($_GET['medium']) && stripos($p['medium'] ?? '', $_GET['medium']) === false) $show = false;
              if (!empty($_GET['q']) && stripos($p['title'] ?? '', $_GET['q']) === false) $show = false;
              if (!$show) continue;
          ?>
            <div class="resource-card card mb-3">
              <div class="card-body">
                <h5 class="card-title"><?=htmlspecialchars($p['title'])?></h5>
                <div class="meta"><?=htmlspecialchars($p['grade'])?> · <?=htmlspecialchars($p['medium'] ?? '')?> · <?=htmlspecialchars($p['term'] ?? '')?> · <?=htmlspecialchars($p['year'] ?? '')?></div>
                <div class="mt-2">
                  <?php if (!empty($p['file'])): ?>
                    <a class="btn btn-sm btn-primary me-2" href="assets/resources/<?=rawurlencode($p['file'])?>" target="_blank" download>Download</a>
                    <a class="btn btn-sm btn-outline-primary" href="assets/resources/<?=rawurlencode($p['file'])?>" target="_blank">View</a>
                  <?php else: ?>
                    <span class="text-muted">File not uploaded</span>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>

  </div>
</div>

<?php require_once __DIR__.'/includes/footer.php'; ?>