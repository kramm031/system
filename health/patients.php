<?php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

// Get list
$res = $conn->query("SELECT * FROM patients ORDER BY id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Patients</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'sidebar.php'; ?>
 
  <div class="content">
    <h2>Patients</h2>
    <a class="btn" href="patient_add.php">+ Add Patient</a>
    <table style="margin-top:12px">
      <thead><tr><th>ID</th><th>Name</th><th>Age</th><th>Created</th><th>Action</th></tr></thead>
      <tbody>
      <?php while($p = $res->fetch_assoc()): ?>
        <tr>
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['name']) ?></td>
          <td><?= htmlspecialchars($p['age']) ?></td>
          <td><?= $p['created_at'] ?></td>
          <td class="actions">

            <a href="patient_view.php?id=<?= $p['id'] ?>">View</a> 
            |
            <a href="patient_edit.php?id=<?= $p['id'] ?>">Edit</a>
            |
            <a href="patient_delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Delete patient?')">Delete</a>

          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
