<?php
// staffs.php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php'); // require login
include 'config/db.php';

// fetch staff records
$res = $conn->query("SELECT * FROM staffs ORDER BY id DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Staffs - Clinic</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
  <h2>Staffs</h2>
  <a class="btn" href="add_staff.php">+ Add Staff</a>

  <table style="margin-top:12px; width:100%">
    <thead>
      <tr><th>ID</th><th>Name</th><th>Age</th><th>Position</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= htmlspecialchars($r['age']) ?></td>
        <td><?= htmlspecialchars($r['position']) ?></td>
        <td><?= $r['created_at'] ?></td>
        <td class="actions">
          <a href="edit_staff.php?id=<?= $r['id'] ?>">Edit</a>
          |
          <a href="delete_staff.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete this staff?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
