<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include "config/db.php";

// JOIN patient name
$sql = "
SELECT a.*, p.name AS patient_name
FROM appointments a
JOIN patients p ON a.patient_id = p.id
ORDER BY a.id DESC
";

$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Appointments</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="content">
  <h2>Appointments</h2>

  <a href="appointments_add.php" class="btn">+ Add Appointment</a>

  <table style="width:100%; margin-top:15px;">
    <thead>
      <tr>
        <th>ID</th>
        <th>Patient</th>
        <th>Date</th>
        <th>Time</th>
        <th>Service</th>
        <th>Notes</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['patient_name']) ?></td>
        <td><?= $row['appoint_date'] ?></td>
        <td><?= $row['appoint_time'] ?></td>
        <td><?= htmlspecialchars($row['service']) ?></td>
        <td><?= htmlspecialchars($row['notes']) ?></td>
        <td>
          <a href="appointments_edit.php?id=<?= $row['id'] ?>">Edit</a>
          |
          <a onclick="return confirm('Delete this appointment?')" 
             href="appointments_delete.php?id=<?= $row['id'] ?>">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>

</div>

</body>
</html>
