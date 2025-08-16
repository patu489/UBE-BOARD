<?php
require_once __DIR__ . '/../src/helpers.php';
start_session();
$pdo = db();
$exists = $pdo->query("SELECT COUNT(*) c FROM users")->fetch()['c'] ?? 0;
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_validate($_POST['csrf'] ?? '')) {
    $msg = 'Invalid CSRF token.';
  } else {
    if ($exists == 0) {
      $name = trim($_POST['name'] ?? 'Administrator');
      $email = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (name, email, role, password_hash) VALUES (?,?, 'admin', ?)");
      $stmt->execute([$name, $email, $hash]);
      $msg = 'Admin user created. You can now log in.';
      $exists = 1;
    } else {
      $msg = 'Setup disabled: users already exist.';
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Setup</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="card" style="max-width:560px;margin:2rem auto;">
    <h1>Initial Setup</h1>
    <?php if ($msg): ?><div class="alert <?php echo ($exists? '':'success'); ?>"><?php echo e($msg); ?></div><?php endif; ?>
    <?php if ($exists == 0): ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Email</label>
      <input type="email" name="email" required>
      <label>Password</label>
      <input type="password" name="password" required>
      <button type="submit">Create Admin</button>
    </form>
    <?php else: ?>
    <p>Setup is already completed. <a class="btn" href="index.php">Go to Login</a></p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
