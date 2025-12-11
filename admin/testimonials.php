<?php
require_once __DIR__.'/../includes/db.php';
session_start();
if (empty($_SESSION['is_admin']) && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM testimonials WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: testimonials.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {
    $name = $_POST['name'];
    $message = $_POST['message'];
    $stmt = $pdo->prepare('INSERT INTO testimonials (name,message) VALUES (?,?)');
    $stmt->execute([$name,$message]);
    header('Location: testimonials.php'); exit;
}

$items = $pdo->query('SELECT * FROM testimonials ORDER BY id DESC')->fetchAll();
?>
<?php require_once __DIR__.'/../includes/header.php'; ?>
<h3>Testimonials</h3>
<form method="post" class="mb-3">
  <div class="mb-2"><input name="name" class="form-control" placeholder="Name" required></div>
  <div class="mb-2"><textarea name="message" class="form-control" placeholder="Message"></textarea></div>
  <button class="btn btn-success">Add Testimonial</button>
</form>
<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($items as $it): ?>
      <tr>
        <td><?= $it['id'] ?></td>
        <td><?= htmlspecialchars($it['name']) ?></td>
        <td><a class="btn btn-sm btn-danger" href="?delete=<?= $it['id'] ?>">Delete</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
