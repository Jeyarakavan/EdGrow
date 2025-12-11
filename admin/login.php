<?php
require_once __DIR__.'/../includes/db.php';
session_start();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'];
    $p = $_POST['password'];
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$u]);
    $admin = $stmt->fetch();
    if ($admin && $admin['password'] === $p) { // NOTE: plaintext for demo; change to password_hash
      $_SESSION['admin'] = $admin['username'];
      // also set unified flags used by user-login flow
      $_SESSION['is_admin'] = 1;
      $_SESSION['user'] = ['username' => $admin['username'], 'name' => $admin['name'] ?? $admin['username'], 'avatar' => 'assets/images/placeholder.jpg'];
      header('Location: dashboard.php'); exit;
    } else {
        $msg = 'Invalid credentials';
    }
}
?>
<?php require_once __DIR__.'/../includes/header.php'; ?>
<h3>Admin Login</h3>
<form method="post">
  <div class="mb-3">
    <input type="text" name="username" class="form-control" placeholder="Username" required>
  </div>
  <div class="mb-3">
    <input type="password" name="password" class="form-control" placeholder="Password" required>
  </div>
  <?php if ($msg): ?><div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <button class="btn btn-primary">Login</button>
</form>
<?php require_once __DIR__.'/../includes/footer.php'; ?>
