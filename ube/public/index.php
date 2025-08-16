<?php
require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/Auth.php';

start_session();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_validate($_POST['csrf'] ?? '')) {
    $error = 'Invalid CSRF token.';
  } else {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (Auth::login($email, $password)) {
      redirect('/dashboard.php');
    } else {
      $error = 'Invalid credentials.';
    }
  }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>UBE DBMS — Login</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <div class="container">
    <div class="card" style="max-width:480px;margin:4rem auto;">
      <h1>Login</h1>
      <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <div style="margin-top:1rem;">
          <button type="submit">Sign in</button>
          <a class="btn secondary" href="setup.php">Setup</a>
        </div>
      </form>
      <footer>Universal Basic Education — DBMS</footer>
    </div>
  </div>
</body>
</html>
