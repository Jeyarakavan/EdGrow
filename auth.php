<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
$msg = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'register') {
        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $gender = $_POST['gender'] ?? '';
        $birth = $_POST['birth_date'] ?? '';
        $username = trim($_POST['username'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $country = trim($_POST['country'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if ($first === '') $errors[] = 'First Name is required.';
        if ($last === '') $errors[] = 'Last Name is required.';
        if ($username === '') $errors[] = 'Username is required.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid E-mail is required.';
        if ($password === '') $errors[] = 'Password is required.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';

        if (empty($errors)) {
            $msg = 'Registration received — demo mode (no account created).';
        }
    } elseif ($action === 'login') {
      $login = trim($_POST['login_user'] ?? '');
      $pw = $_POST['login_password'] ?? '';
      if ($login === '' || $pw === '') {
        $errors[] = 'Please provide username/email and password.';
      } else {
        // Demo: allow admin login via the same form using config constants
        if ((strcasecmp($login, ADMIN_USERNAME) === 0 || strcasecmp($login, 'admin@localhost') === 0) && $pw === ADMIN_PASSWORD) {
          // set session user and admin flag
          $_SESSION['user'] = ['username' => ADMIN_USERNAME, 'name' => 'Administrator', 'avatar' => 'assets/images/placeholder.jpg'];
          $_SESSION['is_admin'] = 1;
          // request client-side redirect to admin dashboard
          $redirect = rtrim(BASE_URL, '/') . '/admin/dashboard.php';
        } else {
          // Non-admin demo login: set a simple session user (demo mode)
          $_SESSION['user'] = ['username' => $login, 'name' => $login, 'avatar' => 'assets/images/placeholder.jpg'];
          $_SESSION['is_admin'] = 0;
          // redirect non-admin users to homepage (no success message)
          $redirect = rtrim(BASE_URL, '/') . '/index.php';
        }
      }
    }
}
?>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <?php if (!empty($msg)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
          <?php endif; ?>
          <?php if (!empty($redirect)): ?>
            <script>window.location.href = '<?= htmlspecialchars($redirect) ?>';</script>
          <?php endif; ?>
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- Centered swap box, separate from card/footer -->
<div class="d-flex justify-content-center my-5">
  <div class="auth-overlay-container" id="authContainer">
    <div class="auth-panel auth-sign-in">
      <h3 class="mb-3 text-center">Welcome Back</h3>
      <form method="post" novalidate>
        <input type="hidden" name="action" value="login">
        <div class="mb-3 input-group">
          <span class="input-group-text"><i class="fa fa-user"></i></span>
          <input name="login_user" class="form-control" placeholder="Username or E-mail">
        </div>
        <div class="mb-3 input-group">
          <span class="input-group-text"><i class="fa fa-lock"></i></span>
          <input name="login_password" type="password" class="form-control" placeholder="Password">
        </div>
        <div class="mb-3 text-center">
          <button class="btn btn-primary w-100">Login</button>
        </div>
        <div class="text-center small"><a href="#" id="openRegister">Don't have an account? Register</a></div>
      </form>
    </div>

    <div class="auth-panel auth-sign-up">
      <h3 class="mb-3 text-center">Create Account</h3>
      <form method="post" id="registerForm" novalidate>
        <input type="hidden" name="action" value="register">
        <div class="mb-2 input-group">
          <span class="input-group-text"><i class="fa fa-user"></i></span>
          <input name="first_name" class="form-control" placeholder="First Name">
        </div>
        <div class="mb-2 input-group">
          <span class="input-group-text"><i class="fa fa-user"></i></span>
          <input name="last_name" class="form-control" placeholder="Last Name">
        </div>
        <div class="mb-2 input-group">
          <span class="input-group-text"><i class="fa fa-envelope"></i></span>
          <input type="email" name="email" class="form-control" placeholder="E-mail Address">
        </div>
        <div class="mb-2 input-group">
          <span class="input-group-text"><i class="fa fa-phone"></i></span>
          <input name="phone" class="form-control" placeholder="Phone Number">
        </div>
        <div class="mb-2 input-group">
          <span class="input-group-text"><i class="fa fa-lock"></i></span>
          <input name="password" type="password" class="form-control" id="password" placeholder="Password">
        </div>
        <div class="mb-3 text-center">
          <button class="btn btn-outline-secondary w-100">Register</button>
        </div>
        <div class="text-center small"><a href="#" id="openLogin">Already have an account? Login</a></div>
      </form>
    </div>

    <div class="auth-overlay">
      <div class="auth-overlay-panel overlay-left">
        <button class="btn btn-outline-light" id="signIn">Sign In</button>
      </div>
      <div class="auth-overlay-panel overlay-right">
        <h4>Welcome!</h4>
        <p>Create an account to get started.</p>
        <button class="btn btn-outline-light" id="signUp">Sign Up</button>
      </div>
    </div>
  </div>
</div>

<script>
  (function(){
    const container = document.getElementById('authContainer');
    const signUpBtn = document.getElementById('signUp');
    const signInBtn = document.getElementById('signIn');
    const openRegister = document.getElementById('openRegister');
    const openLogin = document.getElementById('openLogin');

    function updateOverlayButtons(){
      const isRegister = container.classList.contains('right-panel-active');
      if(signUpBtn) signUpBtn.style.display = isRegister ? 'none' : '';
      if(signInBtn) signInBtn.style.display = isRegister ? '' : 'none';
    }

    function goRegister(e){ e && e.preventDefault(); container.classList.add('right-panel-active'); updateOverlayButtons(); }
    function goLogin(e){ e && e.preventDefault(); container.classList.remove('right-panel-active'); updateOverlayButtons(); }

    if(signUpBtn) signUpBtn.addEventListener('click', goRegister);
    if(signInBtn) signInBtn.addEventListener('click', goLogin);
    if(openRegister) openRegister.addEventListener('click', goRegister);
    if(openLogin) openLogin.addEventListener('click', goLogin);

    // initialize state on load
    updateOverlayButtons();

    // keep buttons updated if class toggled elsewhere
    const obs = new MutationObserver(updateOverlayButtons);
    obs.observe(container, { attributes: true, attributeFilter: ['class'] });
  })();
</script>

<?php require_once __DIR__.'/includes/footer.php'; ?>
