<?php
require_once __DIR__.'/../includes/db.php';
session_start();
if (empty($_SESSION['is_admin']) && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }

$contacts = $pdo->query('SELECT * FROM contacts ORDER BY created_at DESC')->fetchAll();
?>
<?php require_once __DIR__.'/../includes/header.php'; ?>
<h3>Contact Submissions</h3>
<table class="table">
  <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr></thead>
  <tbody>
    <?php foreach ($contacts as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td><?= htmlspecialchars($c['email']) ?></td>
        <td><?= htmlspecialchars($c['message']) ?></td>
        <td><?= $c['created_at'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
