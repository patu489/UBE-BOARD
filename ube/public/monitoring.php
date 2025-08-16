<?php
require_once __DIR__ . '/../src/helpers.php';
require_login();
$pdo = db();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_validate($_POST['csrf'] ?? '')) {
    $msg = 'Invalid CSRF token.';
  } else {
    $id = intval($_POST['id'] ?? 0);
    $school_id = intval($_POST['school_id'] ?? 0);
    $observation_findings = trim($_POST['observation_findings'] ?? '');
    $action_taken = trim($_POST['action_taken'] ?? '');
    $recommendation = trim($_POST['recommendation'] ?? '');
    $date_visited = trim($_POST['date_visited'] ?? '');
    $officer_id = user()['id'];
    if ($id > 0) {
      $stmt = $pdo->prepare("UPDATE monitoring_records SET school_id=?, officer_id=?, observation_findings=?, action_taken=?, recommendation=?, date_visited=? WHERE id=?");
      $stmt->execute([$school_id, $officer_id, $observation_findings, $action_taken, $recommendation, $date_visited, $id]);
      $msg = 'Updated successfully.';
    } else {
      $stmt = $pdo->prepare("INSERT INTO monitoring_records (school_id, officer_id, observation_findings, action_taken, recommendation, date_visited) VALUES (?,?,?,?,?,?)");
      $stmt->execute([$school_id, $officer_id, $observation_findings, $action_taken, $recommendation, $date_visited]);
      $msg = 'Recorded successfully.';
    }
  }
}

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
  $pdo->prepare("DELETE FROM monitoring_records WHERE id=?")->execute([intval($_GET['id'])]);
  redirect('/monitoring.php');
}

$items = $pdo->query("SELECT mr.*, s.name AS school_name, u.name AS officer_name
                      FROM monitoring_records mr
                      JOIN schools s ON s.id = mr.school_id
                      JOIN users u ON u.id = mr.officer_id
                      ORDER BY mr.date_visited DESC")->fetchAll();
$schools = $pdo->query("SELECT id, name FROM schools ORDER BY name")->fetchAll();

$edit = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
  $stmt = $pdo->prepare("SELECT * FROM monitoring_records WHERE id=?");
  $stmt->execute([intval($_GET['id'])]);
  $edit = $stmt->fetch();
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Monitoring</title>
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
  <div class="row">
    <div class="col card">
      <h1>Record Monitoring Visit</h1>
      <?php if ($msg): ?><div class="alert success"><?php echo e($msg); ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? 0); ?>">
        <label>School</label>
        <select name="school_id" required>
          <option value="">-- select school --</option>
          <?php foreach ($schools as $s): ?>
            <option value="<?php echo (int)$s['id']; ?>" <?php if (($edit['school_id'] ?? 0)==$s['id']) echo 'selected'; ?>><?php echo e($s['name']); ?></option>
          <?php endforeach; ?>
        </select>
        <label>Observation / Findings</label>
        <textarea name="observation_findings" rows="4" required><?php echo e($edit['observation_findings'] ?? ''); ?></textarea>
        <label>Action Taken</label>
        <textarea name="action_taken" rows="3"><?php echo e($edit['action_taken'] ?? ''); ?></textarea>
        <label>Recommendation</label>
        <textarea name="recommendation" rows="3"><?php echo e($edit['recommendation'] ?? ''); ?></textarea>
        <label>Date Visited</label>
        <input type="date" name="date_visited" value="<?php echo e($edit['date_visited'] ?? ''); ?>" required>
        <button type="submit"><?php echo ($edit ? 'Update' : 'Save'); ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="monitoring.php">Cancel</a><?php endif; ?>
      </form>
    </div>
    <div class="col card">
      <h2>Recent Visits</h2>
      <table class="table">
        <thead><tr><th>Date</th><th>School</th><th>Officer</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo e($it['date_visited']); ?></td>
            <td><?php echo e($it['school_name']); ?></td>
            <td><?php echo e($it['officer_name']); ?></td>
            <td>
              <a class="btn" href="monitoring.php?action=edit&id=<?php echo (int)$it['id']; ?>">Edit</a>
              <a class="btn secondary" href="monitoring.php?action=delete&id=<?php echo (int)$it['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
