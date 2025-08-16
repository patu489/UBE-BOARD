<?php
require_once __DIR__ . '/../src/helpers.php';
require_login();
require_role(['admin']);
$pdo = db();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {{
  if (!csrf_validate($_POST['csrf'] ?? '')) {{ $msg = 'Invalid CSRF token.'; }}
  else {{
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $state = trim($_POST['state'] ?? '');
    if ($id > 0) {{
      $stmt = $pdo->prepare("UPDATE schools SET name=?, address=?, state=? WHERE id=?");
      $stmt->execute([$name, $address, $state, $id]);
      $msg = 'Updated successfully.';
    }} else {{
      $stmt = $pdo->prepare("INSERT INTO schools (name, address, state) VALUES (?, ?, ?)");
      $stmt->execute([$name, $address, $state]);
      $msg = 'Created successfully.';
    }}
  }}
}}

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {{
  $pdo->prepare("DELETE FROM schools WHERE id=?")->execute([intval($_GET['id'])]);
  redirect('/schools.php');
}}

$items = $pdo->query("SELECT * FROM schools ORDER BY id DESC")->fetchAll();
$edit = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {{
  $stmt = $pdo->prepare("SELECT * FROM schools WHERE id=?");
  $stmt->execute([intval($_GET['id'])]);
  $edit = $stmt->fetch();
}}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Schools</title>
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
      <h1>Schools</h1>
      <?php if ($msg): ?><div class="alert success"><?php echo e($msg); ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? 0); ?>">
        <label>Name</label>\n        <input type="text" name="name" value="<?php echo e($edit['name'] ?? ''); ?>" required>\n        <label>Address</label>\n        <input type="text" name="address" value="<?php echo e($edit['address'] ?? ''); ?>" required>\n        <label>State</label>\n        <input type="text" name="state" value="<?php echo e($edit['state'] ?? ''); ?>" required>\n        
        <button type="submit"><?php echo ($edit ? 'Update' : 'Create'); ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="schools.php">Cancel</a><?php endif; ?>
      </form>
    </div>
    <div class="col card">
      <h2>All Records</h2>
      <table class="table">
        <thead><tr><th>ID</th><th>Name</th><th>Address</th><th>State</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo (int)$it['id']; ?></td>
            <td><?php echo e($it['name']); ?></td><td><?php echo e($it['address']); ?></td><td><?php echo e($it['state']); ?></td>
            <td>
              <a class="btn" href="schools.php?action=edit&id=<?php echo (int)$it['id']; ?>">Edit</a>
              <a class="btn secondary" href="schools.php?action=delete&id=<?php echo (int)$it['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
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
