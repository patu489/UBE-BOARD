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
    $reg_no = trim($_POST['reg_no'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $other_name = trim($_POST['other_name'] ?? '');
    $dob = trim($_POST['dob'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $contact_address = trim($_POST['contact_address'] ?? '');
    $state = trim($_POST['state'] ?? '');
    $session_enrolled = trim($_POST['session_enrolled'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $school_id = trim($_POST['school_id'] ?? '');
    if ($id > 0) {{
      $stmt = $pdo->prepare("UPDATE pupils SET reg_no=?, surname=?, other_name=?, dob=?, email=?, phone=?, contact_address=?, state=?, session_enrolled=?, class=?, school_id=? WHERE id=?");
      $stmt->execute([$reg_no, $surname, $other_name, $dob, $email, $phone, $contact_address, $state, $session_enrolled, $class, $school_id, $id]);
      $msg = 'Updated successfully.';
    }} else {{
      $stmt = $pdo->prepare("INSERT INTO pupils (reg_no, surname, other_name, dob, email, phone, contact_address, state, session_enrolled, class, school_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt->execute([$reg_no, $surname, $other_name, $dob, $email, $phone, $contact_address, $state, $session_enrolled, $class, $school_id]);
      $msg = 'Created successfully.';
    }}
  }}
}}

if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {{
  $pdo->prepare("DELETE FROM pupils WHERE id=?")->execute([intval($_GET['id'])]);
  redirect('/pupils.php');
}}

$items = $pdo->query("SELECT * FROM pupils ORDER BY id DESC")->fetchAll();
$edit = null;
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {{
  $stmt = $pdo->prepare("SELECT * FROM pupils WHERE id=?");
  $stmt->execute([intval($_GET['id'])]);
  $edit = $stmt->fetch();
}}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pupils</title>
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
      <h1>Pupils</h1>
      <?php if ($msg): ?><div class="alert success"><?php echo e($msg); ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="csrf" value="<?php echo e(csrf_token()); ?>">
        <input type="hidden" name="id" value="<?php echo e($edit['id'] ?? 0); ?>">
        <label>Reg No</label>\n        <input type="text" name="reg_no" value="<?php echo e($edit['reg_no'] ?? ''); ?>" required>\n        <label>Surname</label>\n        <input type="text" name="surname" value="<?php echo e($edit['surname'] ?? ''); ?>" required>\n        <label>Other Name</label>\n        <input type="text" name="other_name" value="<?php echo e($edit['other_name'] ?? ''); ?>" required>\n        <label>Date of Birth</label>\n        <input type="date" name="dob" value="<?php echo e($edit['dob'] ?? ''); ?>" required>\n        <label>Email</label>\n        <input type="email" name="email" value="<?php echo e($edit['email'] ?? ''); ?>" required>\n        <label>Phone</label>\n        <input type="text" name="phone" value="<?php echo e($edit['phone'] ?? ''); ?>" required>\n        <label>Contact Address</label>\n        <input type="text" name="contact_address" value="<?php echo e($edit['contact_address'] ?? ''); ?>" required>\n        <label>State</label>\n        <input type="text" name="state" value="<?php echo e($edit['state'] ?? ''); ?>" required>\n        <label>Session Enrolled</label>\n        <input type="text" name="session_enrolled" value="<?php echo e($edit['session_enrolled'] ?? ''); ?>" required>\n        <label>Class</label>\n        <input type="text" name="class" value="<?php echo e($edit['class'] ?? ''); ?>" required>\n        <label>School ID</label>\n        <input type="number" name="school_id" value="<?php echo e($edit['school_id'] ?? ''); ?>" required>\n        
        <button type="submit"><?php echo ($edit ? 'Update' : 'Create'); ?></button>
        <?php if ($edit): ?><a class="btn secondary" href="pupils.php">Cancel</a><?php endif; ?>
      </form>
    </div>
    <div class="col card">
      <h2>All Records</h2>
      <table class="table">
        <thead><tr><th>ID</th><th>Reg No</th><th>Surname</th><th>Other Name</th><th>Date of Birth</th><th>Email</th><th>Phone</th><th>Contact Address</th><th>State</th><th>Session Enrolled</th><th>Class</th><th>School ID</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
          <tr>
            <td><?php echo (int)$it['id']; ?></td>
            <td><?php echo e($it['reg_no']); ?></td><td><?php echo e($it['surname']); ?></td><td><?php echo e($it['other_name']); ?></td><td><?php echo e($it['dob']); ?></td><td><?php echo e($it['email']); ?></td><td><?php echo e($it['phone']); ?></td><td><?php echo e($it['contact_address']); ?></td><td><?php echo e($it['state']); ?></td><td><?php echo e($it['session_enrolled']); ?></td><td><?php echo e($it['class']); ?></td><td><?php echo e($it['school_id']); ?></td>
            <td>
              <a class="btn" href="pupils.php?action=edit&id=<?php echo (int)$it['id']; ?>">Edit</a>
              <a class="btn secondary" href="pupils.php?action=delete&id=<?php echo (int)$it['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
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
