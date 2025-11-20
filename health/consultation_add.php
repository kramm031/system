<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include 'config/db.php';

// get patients
$patients = $conn->query("SELECT * FROM patients ORDER BY name ASC");

// get staffs
$staffs = $conn->query("SELECT * FROM staffs ORDER BY position ASC");

if(isset($_POST['save'])){
    $patient_id = intval($_POST['patient_id']);
    $staff_id = intval($_POST['staff_id']);
    $reason = $conn->real_escape_string($_POST['reason']);
    $notes = $conn->real_escape_string($_POST['notes']);

    $conn->query("
        INSERT INTO consultations (patient_id, staff_id, reason, notes)
        VALUES ($patient_id, $staff_id, '$reason', '$notes')
    ");

    header("Location: consultation_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Consultation</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
  <h2>Add Consultation</h2>

  <form method="POST">

    <label>Select Patient</label>
    <select name="patient_id" required>
      <option value="">Select Patient</option>
      <?php while($p = $patients->fetch_assoc()): ?>
        <option value="<?= $p['id'] ?>">
          <?= htmlspecialchars($p['name']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Select Staff</label>
    <select name="staff_id" required>
      <option value="">Select Staff</option>
      <?php while($s = $staffs->fetch_assoc()): ?>
        <option value="<?= $s['id'] ?>">
          <?= htmlspecialchars($s['position']) ?> - <?= htmlspecialchars($s['name']) ?>
        </option>
      <?php endwhile; ?>
    </select>

    <label>Reason for Consultation</label>
    <textarea name="reason"></textarea>

    <label>Notes</label>
    <textarea name="notes"></textarea>

    <button class="btn" name="save">Save Consultation</button>
    <a href="consultation_list.php" style="margin-left:10px">Cancel</a>

  </form>
</div>

</body>
</html>
