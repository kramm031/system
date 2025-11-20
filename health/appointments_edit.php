<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include "config/db.php";

$id = intval($_GET['id']);

// get existing appointment
$app = $conn->query("SELECT * FROM appointments WHERE id=$id")->fetch_assoc();
if(!$app){
    header("Location: appointments.php");
    exit;
}

// load patients
$patients = $conn->query("SELECT * FROM patients ORDER BY name ASC");

if(isset($_POST['update'])){
    $pid = intval($_POST['patient_id']);
    $date = $_POST['appoint_date'];
    $time = $_POST['appoint_time'];
    $service = $conn->real_escape_string($_POST['service']);
    $notes = $conn->real_escape_string($_POST['notes']);

    $conn->query("
        UPDATE appointments SET
            patient_id = $pid,
            appoint_date = '$date',
            appoint_time = '$time',
            service = '$service',
            notes = '$notes'
        WHERE id = $id
    ");

    header("Location: appointments.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Appointment</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include "sidebar.php"; ?>

<div class="content">
  <h2>Edit Appointment</h2>

  <form method="POST">

    <label>Patient</label>
    <select name="patient_id" required>
      <?php while($p = $patients->fetch_assoc()): ?>
      <option value="<?= $p['id'] ?>"
        <?= ($p['id'] == $app['patient_id']) ? 'selected' : '' ?>>
        <?= htmlspecialchars($p['name']) ?>
      </option>
      <?php endwhile; ?>
    </select>

    <label>Date</label>
    <input type="date" name="appoint_date" value="<?= $app['appoint_date'] ?>" required>

    <label>Time</label>
    <input type="time" name="appoint_time" value="<?= $app['appoint_time'] ?>" required>

    <label>Service</label>
    <input name="service" value="<?= htmlspecialchars($app['service']) ?>" required>

    <label>Notes</label>
    <textarea name="notes"><?= htmlspecialchars($app['notes']) ?></textarea>

    <button class="btn" name="update">Update</button>
    <a href="appointments.php" style="margin-left:8px">Cancel</a>
  </form>

</div>

</body>
</html>
