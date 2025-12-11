<?php
require_once __DIR__.'/../includes/header.php';
// simple admin manager using JSON storage
if (empty($_SESSION['is_admin']) && empty($_SESSION['admin'])) { header('Location: ../auth.php'); exit; }

$dataFile = __DIR__.'/../data/resources.json';
$storageDir = __DIR__.'/../assets/resources';
if (!is_dir($storageDir)) mkdir($storageDir, 0755, true);
 $resources = [];
 if (file_exists($dataFile)) $resources = json_decode(file_get_contents($dataFile), true) ?: [];

// allowed upload rules
$allowedExt = ['pdf','doc','docx','zip'];
$maxBytes = 10 * 1024 * 1024; // 10 MB

// prepare edit state
$editId = $_GET['edit'] ?? '';
$editing = null;
if ($editId) {
  foreach ($resources as $r) if ($r['id'] == $editId) { $editing = $r; break; }
}

// handle delete
if (isset($_GET['delete'])) {
  $id = $_GET['delete'];
  foreach ($resources as $i => $r) {
    if ($r['id'] == $id) {
      if (!empty($r['file']) && file_exists(__DIR__.'/../assets/resources/'.$r['file'])) unlink(__DIR__.'/../assets/resources/'.$r['file']);
      array_splice($resources, $i, 1);
      file_put_contents($dataFile, json_encode($resources, JSON_PRETTY_PRINT));
      header('Location: resources.php'); exit;
    }
  }
}

// handle add
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $grade = trim($_POST['grade'] ?? '');
  $medium = trim($_POST['medium'] ?? '');
  $term = trim($_POST['term'] ?? '');
  $year = trim($_POST['year'] ?? '');
  $type = trim($_POST['type'] ?? '');
  $edit_id = trim($_POST['edit_id'] ?? '');

  if ($title === '' || $grade === '') $errors[] = 'Title and Grade are required.';

  $filename = '';
  if (!empty($_FILES['file']['name'])) {
    $orig = basename($_FILES['file']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) {
      $errors[] = 'Invalid file type. Allowed: ' . implode(', ', $allowedExt);
    } elseif ($_FILES['file']['size'] > $maxBytes) {
      $errors[] = 'File is too large. Max 10MB.';
    } else {
      $safeName = preg_replace('/[^a-zA-Z0-9_-]/','_',pathinfo($orig, PATHINFO_FILENAME));
      $filename = time().'-'.bin2hex(random_bytes(4)).'-'.$safeName.'.'.$ext;
      $dst = $storageDir.DIRECTORY_SEPARATOR.$filename;
      if (!move_uploaded_file($_FILES['file']['tmp_name'], $dst)) {
        $errors[] = 'Failed to move uploaded file.';
        $filename = '';
      }
    }
  }

  if (empty($errors)) {
    if ($edit_id) {
      // update existing
      foreach ($resources as $i => $r) {
        if ($r['id'] == $edit_id) {
          // remove old file if replaced
          if ($filename && !empty($r['file']) && file_exists($storageDir.DIRECTORY_SEPARATOR.$r['file'])) unlink($storageDir.DIRECTORY_SEPARATOR.$r['file']);
          $resources[$i]['title'] = $title;
          $resources[$i]['grade'] = $grade;
          $resources[$i]['medium'] = $medium;
          $resources[$i]['term'] = $term;
          $resources[$i]['year'] = $year;
          $resources[$i]['type'] = $type;
          if ($filename) $resources[$i]['file'] = $filename;
          break;
        }
      }
    } else {
      // add new
      $entry = [
        'id' => (string)time().rand(100,999),
        'title' => $title,
        'grade' => $grade,
        'medium' => $medium,
        'term' => $term,
        'year' => $year,
        'type' => $type,
        'file' => $filename
      ];
      $resources[] = $entry;
    }
    file_put_contents($dataFile, json_encode($resources, JSON_PRETTY_PRINT));
    header('Location: resources.php'); exit;
  }
}
?>

<div class="container my-5">
  <h2>Admin: Manage Resources</h2>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><?php foreach($errors as $e) echo '<div>'.htmlspecialchars($e).'</div>'; ?></div>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" class="mb-4">
    <div class="row">
      <?php $val = $editing ?? null; ?>
      <div class="col-md-6 mb-2"><input class="form-control" name="title" placeholder="Title" required value="<?= htmlspecialchars($val['title'] ?? '') ?>"></div>
      <div class="col-md-3 mb-2">
        <select class="form-control" name="grade">
          <option value="">Select grade</option>
          <?php for($g=1;$g<=12;$g++): $glabel = 'Grade '.str_pad($g,2,'0',STR_PAD_LEFT); ?>
            <option <?= (isset($val['grade']) && $val['grade']==$glabel)?'selected':'' ?>><?= $glabel ?></option>
          <?php endfor; ?>
          <option <?= (isset($val['grade']) && $val['grade']=='Grade 05 (Scholarship)')?'selected':'' ?>>Grade 05 (Scholarship)</option>
          <option <?= (isset($val['grade']) && $val['grade']=='Grade 11 (O/L)')?'selected':'' ?>>Grade 11 (O/L)</option>
          <option <?= (isset($val['grade']) && $val['grade']=='Grade 12 (A/L)')?'selected':'' ?>>Grade 12 (A/L)</option>
        </select>
      </div>
      <div class="col-md-3 mb-2"><input class="form-control" name="medium" placeholder="Medium (Tamil/English)" value="<?= htmlspecialchars($val['medium'] ?? '') ?>"></div>
      <div class="col-md-2 mb-2"><input class="form-control" name="term" placeholder="Term (1/2/3)" value="<?= htmlspecialchars($val['term'] ?? '') ?>"></div>
      <div class="col-md-2 mb-2"><input class="form-control" name="year" placeholder="Year" value="<?= htmlspecialchars($val['year'] ?? '') ?>"></div>
      <div class="col-md-3 mb-2">
        <select class="form-control" name="type">
          <option <?= (isset($val['type']) && $val['type']=='Exam Paper')?'selected':'' ?>>Exam Paper</option>
          <option <?= (isset($val['type']) && $val['type']=='Scheme')?'selected':'' ?>>Scheme</option>
          <option <?= (isset($val['type']) && $val['type']=='Notes')?'selected':'' ?>>Notes</option>
        </select>
      </div>
      <div class="col-md-7 mb-2"><input type="file" name="file" class="form-control"></div>
      <?php if ($editing): ?>
        <input type="hidden" name="edit_id" value="<?= htmlspecialchars($editing['id']) ?>">
        <div class="col-12"><button class="btn btn-success">Save Changes</button> <a class="btn btn-secondary" href="resources.php">Cancel</a></div>
      <?php else: ?>
        <div class="col-12"><button class="btn btn-primary">Add Resource</button></div>
      <?php endif; ?>
    </div>
  </form>

  <h4>Existing Resources</h4>
  <div class="mb-3 d-flex gap-2">
    <form method="get" class="d-flex gap-2">
      <input name="q" class="form-control" placeholder="Search title..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
      <select name="only" class="form-control">
        <option value="">All types</option>
        <option value="exam" <?= (($_GET['only'] ?? '')==='exam')?'selected':'' ?>>Only Exam Papers</option>
      </select>
      <button class="btn btn-outline-secondary">Filter</button>
    </form>
  </div>
  <table class="table table-striped">
    <thead><tr><th>Title</th><th>Grade</th><th>Type</th><th>File</th><th>Actions</th></tr></thead>
    <tbody>
      <?php
        $q = strtolower(trim($_GET['q'] ?? ''));
        $onlyExam = (($_GET['only'] ?? '') === 'exam');
        foreach ($resources as $r):
          if ($q !== '' && stripos($r['title'], $q) === false) continue;
          if ($onlyExam && strtolower($r['type']) !== 'exam paper') continue;
      ?>
        <tr>
          <td><?=htmlspecialchars($r['title'])?></td>
          <td><?=htmlspecialchars($r['grade'])?></td>
          <td><?=htmlspecialchars($r['type'])?></td>
          <td>
            <?php if (!empty($r['file'])): ?>
              <a class="btn btn-sm btn-outline-primary" href="../assets/resources/<?= rawurlencode($r['file']) ?>" target="_blank">Download</a>
            <?php else: ?>—<?php endif; ?>
          </td>
          <td>
            <a class="btn btn-sm btn-secondary" href="resources.php?edit=<?= rawurlencode($r['id']) ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="resources.php?delete=<?=rawurlencode($r['id'])?>" onclick="return confirm('Delete?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

</div>

<?php require_once __DIR__.'/../includes/footer.php'; ?>