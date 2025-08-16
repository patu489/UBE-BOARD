<?php
require_once __DIR__ . '/../src/helpers.php';
require_login();
$pdo = db();
$u = user();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_validate($_POST['csrf'] ?? '')) {
    $msg = 'Invalid CSRF token.';
  } else {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("UPDATE users SET name=? WHERE id=?");
    $stmt->execute([$name, $u['id']]);
    if ($password) {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$hash, $u['id']]);
    }
    $_SESSION['user']['name'] = $name;
    $msg = 'Profile updated.';
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profile</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
<div class="container">
  <div class="nav">
    <a href="dashboard.php">Dashboard</a>
    <a href="schools.php">Schools</a>
    <a href="teachers.php">Teachers</a>
    <a href="pupils.php">Pupils</a>
    <a href="monitoring.php">Monitoring</a>
    <a href="reports.php">Reports</a>
    <a href="profile.php">Profile</a>
    <a href="logout.php">Logout</a>
  </div>
  <div class="card" style="max-width:560px;">
    <h1>My Profile</h1>
    <?php if ($msg): ?><div class="alert success"><?php echo e($msg); ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
      <label>Name</label>
      <input type="text" name="name" value="<?php echo e($u['name']); ?>" required>
      <label>New Password (optional)</label>
      <input type="password" name="password">
      <button type="submit">Save</button>
    </form>
  </div>
</div>
</body>
</html>
