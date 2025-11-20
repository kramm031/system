<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include 'config/db.php';

// JOIN: to show patient name + staff name
$sql = "
SELECT c.*, 
       p.name AS patient_name,
       s.name AS staff_name
FROM consultations c
JOIN patients p ON c.patient_id = p.id
JOIN staffs s ON c.staff_id = s.id
ORDER BY c.id DESC
";

$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Consultations</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'sidebar.php'; ?>

<<div class="content">
  <h2>Consultations</h2>
  <a href="consultation_add.php" class="btn">+ Add Consultation</a>

  <table style="margin-top:15px; width:100%">
    <thead>
      <tr>
        <th>ID</th>
        <th>Patient</th>
        <th>Staff</th>
        <th>Reason</th>
        <th>Notes</th>
        <th>Date</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['patient_name']) ?></td>
        <td><?= htmlspecialchars($row['staff_name']) ?></td>
        <td><?= htmlspecialchars($row['reason']) ?></td>
        <td><?= htmlspecialchars($row['notes']) ?></td>
        <td><?= $row['created_at'] ?></td>
        <td>

          <a href="consultation_edit.php?id=<?= $row['id'] ?>">Edit</a>
           |
          <a onclick="return confirm('Delete consultation?')" 
             href="consultation_delete.php?id=<?= $row['id'] ?>">
             Delete
          </a>

        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
