<?php
require_once __DIR__.'/../includes/db.php';
session_start();
if (empty($_SESSION['is_admin']) && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM programs WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: programs.php'); exit;
}

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $stmt = $pdo->prepare('INSERT INTO programs (title,description) VALUES (?,?)');
    $stmt->execute([$title,$desc]);
    header('Location: programs.php'); exit;
}

$programs = $pdo->query('SELECT * FROM programs ORDER BY id DESC')->fetchAll();
?>
<?php require_once __DIR__.'/../includes/header.php'; ?>
<h3>Programs</h3>
<form method="post" class="mb-3">
  <div class="mb-2"><input name="title" class="form-control" placeholder="Title" required></div>
  <div class="mb-2"><textarea name="description" class="form-control" placeholder="Description"></textarea></div>
  <button class="btn btn-success">Add Program</button>
</form>
<table class="table">
  <thead><tr><th>ID</th><th>Title</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($programs as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['title']) ?></td>
        <td><a class="btn btn-sm btn-danger" href="?delete=<?= $p['id'] ?>">Delete</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
