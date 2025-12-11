<?php
require_once __DIR__.'/../includes/db.php';
session_start();
if (empty($_SESSION['is_admin']) && empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
?>
<?php require_once __DIR__.'/../includes/header.php'; ?>
<h3>Admin Dashboard</h3>
<p class="admin-note">Manage Programs, Posts, Testimonials, and Contact Submissions.</p>
<div class="list-group">
  <a class="list-group-item" href="programs.php">Manage Programs</a>
  <a class="list-group-item" href="testimonials.php">Manage Testimonials</a>
  <a class="list-group-item" href="posts.php">Manage Posts</a>
  <a class="list-group-item" href="contacts.php">Contact Submissions</a>
</div>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
