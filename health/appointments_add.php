<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include "config/db.php";

// get patients
$patients = $conn->query("SELECT * FROM patients ORDER BY name ASC");

if(isset($_POST['save'])){
    $pid = intval($_POST['patient_id']);
    $date = $_POST['appoint_date'];
    $time = $_POST['appoint_time'];
    $service = $conn->real_escape_string($_POST['service']);
    $notes = $conn->real_escape_string($_POST['notes']);

    $conn->query("
        INSERT INTO appointments (patient_id, appoint_date, appoint_time, service, notes)
        VALUES ($pid, '$date', '$time', '$service', '$notes')
    ");

    header("Location: appointments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Appointment</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include "sidebar.php"; ?>

<div class="content">
  <h2>Add Appointment</h2>

  <form method="POST">
    <label>Patient</label>
    <select required name="patient_id">
      <option value="">Select Patient</option>
      <?php while($p = $patients->fetch_assoc()): ?>
        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
      <?php endwhile; ?>
    </select>

    <label>Date</label>
    <input type="date" name="appoint_date" required>

    <label>Time</label>
    <input type="time" name="appoint_time" required>

    <label>Service</label>
    <input name="service" required>

    <label>Notes</label>
    <textarea name="notes"></textarea>

    <button class="btn" name="save">Save</button>
    <a href="appointments.php" style="margin-left:8px">Cancel</a>
  </form>

</div>
</body>
</html>
