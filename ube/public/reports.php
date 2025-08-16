<?php
require_once __DIR__ . '/../src/helpers.php';
require_login();
$pdo = db();
$by_state = $pdo->query("SELECT state, COUNT(*) c FROM schools GROUP BY state ORDER BY c DESC")->fetchAll();
$visits_by_month = $pdo->query("SELECT DATE_FORMAT(date_visited, '%Y-%m') ym, COUNT(*) c FROM monitoring_records GROUP BY ym ORDER BY ym DESC LIMIT 12")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reports</title>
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
    <h1>Reports</h1>
    <div class="row">
      <div class="col">
        <h3>Schools by State</h3>
        <table class="table">
          <thead><tr><th>State</th><th>Count</th></tr></thead>
          <tbody>
          <?php foreach ($by_state as $r): ?>
            <tr><td><?php echo e($r['state']); ?></td><td><?php echo (int)$r['c']; ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="col">
        <h3>Visits by Month (last 12)</h3>
        <table class="table">
          <thead><tr><th>Month</th><th>Visits</th></tr></thead>
          <tbody>
          <?php foreach ($visits_by_month as $r): ?>
            <tr><td><?php echo e($r['ym']); ?></td><td><?php echo (int)$r['c']; ?></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
