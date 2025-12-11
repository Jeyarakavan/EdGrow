<?php
require_once __DIR__.'/config.php';
// start session for auth state
if (session_status() === PHP_SESSION_NONE) session_start();

// detect resources page to render a simplified nav
$current_script = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EdGrow - Empowering Education</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light site-header">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>/index.php">
      <img src="<?= BASE_URL ?>/assets/images/EdGrowLogo.png" alt="EdGrow" class="header-logo me-2">
      <span>EdGrow</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <?php if (in_array($current_script, ['resources.php','pastpapers.php','resources_about.php'])): ?>
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/resources.php">Resources</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pastpapers.php">Past Papers</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/resources_about.php">About</a></li>
          <li class="nav-item ms-2">
            <a class="btn btn-habb d-flex align-items-center" href="https://habb.lk/" target="_blank" rel="noopener">
              <img src="<?= BASE_URL ?>/assets/images/HubbLogo.png" alt="Habb" height="22" class="me-2">habb.lk
            </a>
          </li>
        </ul>
      <?php else: ?>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/resources.php">Resources</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/pastpapers.php">Past Papers</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/programs.php">Programs</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/blog.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/contact.php">Contact</a></li>
          <li class="nav-item"><a class="btn btn-habb d-flex align-items-center ms-2" href="https://habb.lk/" target="_blank" rel="noopener">
            <img src="<?= BASE_URL ?>/assets/images/HubbLogo.png" alt="Habb" height="22" class="me-2">habb.lk
          </a></li>
          <?php if (!empty($_SESSION['user'])): 
            $user = $_SESSION['user'];
            $avatarRaw = $user['avatar'] ?? '';
            if ($avatarRaw) {
              $avatar = (strpos($avatarRaw, 'http') === 0) ? $avatarRaw : rtrim(BASE_URL, '/') . '/' . ltrim($avatarRaw, '/');
            } else {
              $avatar = rtrim(BASE_URL, '/') . '/assets/images/placeholder.jpg';
            }
          ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="<?= htmlspecialchars($avatar) ?>" alt="avatar" class="nav-avatar me-2"> 
                <span><?= htmlspecialchars($user['name'] ?? $user['username'] ?? 'User') ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/profile.php">Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>/logout.php">Logout</a></li>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/auth.php">Login / Register</a></li>
          <?php endif; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="container mt-4">
  <?php
  // simple breadcrumb showing where the user is
  $labels = [
    'index.php' => 'Home',
    'resources.php' => 'Resources',
    'pastpapers.php' => 'Past Papers',
    'resources_about.php' => 'About Resources',
    'about.php' => 'About',
    'programs.php' => 'Programs',
    'blog.php' => 'Blog',
    'contact.php' => 'Contact',
    'auth.php' => 'Account'
  ];
  $current_label = $labels[$current_script] ?? ucfirst(pathinfo($current_script, PATHINFO_FILENAME));
  ?>
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($current_label) ?></li>
    </ol>
  </nav>
