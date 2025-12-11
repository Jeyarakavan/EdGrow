<?php
require_once __DIR__.'/../includes/db.php';
session_start();
if (empty($_SESSION['is_admin']) && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }

// create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $stmt = $pdo->prepare('INSERT INTO posts (title,content) VALUES (?,?)');
    $stmt->execute([$_POST['title'], $_POST['content']]);
    header('Location: posts.php'); exit;
}

// delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$id]);
    header('Location: posts.php'); exit;
}

$posts = $pdo->query('SELECT * FROM posts ORDER BY id DESC')->fetchAll();
?>
<?php require_once __DIR__.'/../includes/header.php'; ?>
<h3>Posts</h3>
<form method="post" class="mb-3">
  <input name="title" class="form-control mb-2" placeholder="Title" required>
  <textarea name="content" class="form-control mb-2" placeholder="Content"></textarea>
  <button class="btn btn-success">Add Post</button>
</form>
<table class="table">
  <thead><tr><th>ID</th><th>Title</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($posts as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['title']) ?></td>
        <td><a class="btn btn-sm btn-danger" href="?delete=<?= $p['id'] ?>">Delete</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
