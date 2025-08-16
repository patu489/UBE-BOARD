<?php
require_once __DIR__ . '/../src/helpers.php';
require_login();
$u = user();
$pdo = db();
$counts = [
  'schools' => $pdo->query('SELECT COUNT(*) c FROM schools')->fetch()['c'] ?? 0,
  'teachers' => $pdo->query('SELECT COUNT(*) c FROM teachers')->fetch()['c'] ?? 0,
  'pupils' => $pdo->query('SELECT COUNT(*) c FROM pupils')->fetch()['c'] ?? 0,
  'visits' => $pdo->query('SELECT COUNT(*) c FROM monitoring_records')->fetch()['c'] ?? 0,
];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard</title>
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

  <div class="card">
    <h1>Welcome, <?php echo e($u['name']); ?> 👋</h1>
    <p>Role: <strong><?php echo e($u['role']); ?></strong></p>
    <div class="row">
      <div class="col card"><h2>Schools</h2><p style="font-size:2rem;"><?php echo (int)$counts['schools']; ?></p></div>
      <div class="col card"><h2>Teachers</h2><p style="font-size:2rem;"><?php echo (int)$counts['teachers']; ?></p></div>
      <div class="col card"><h2>Pupils</h2><p style="font-size:2rem;"><?php echo (int)$counts['pupils']; ?></p></div>
      <div class="col card"><h2>Visits</h2><p style="font-size:2rem;"><?php echo (int)$counts['visits']; ?></p></div>
    </div>
  </div>
</div>
</body>
</html>
