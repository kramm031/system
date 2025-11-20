<?php
// add_staff.php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

if(isset($_POST['save'])){
    $name = $conn->real_escape_string($_POST['name']);
    $age = intval($_POST['age']);
    $position = $conn->real_escape_string($_POST['position']);

    $conn->query("INSERT INTO staffs (name, age, position) VALUES ('$name', '$age', '$position')");
    header('Location: staffs.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Staff</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
  <h2>Add Staff</h2>
  <form method="post" style="max-width:480px">
    <label>Name</label>
    <input name="name" required>
    <label>Age</label>
    <input name="age" type="number">
    <label>Position</label>
    <select name="position" required>
      <option>Admin</option>
      <option>Doctor</option>
      <option>Nurse</option>
      <option>Midwife</option>
    </select>
    <div style="margin-top:12px">
      <button class="btn" type="submit" name="save">Save Staff</button>
      <a href="staffs.php" style="margin-left:8px">Cancel</a>
    </div>
  </form>
</div>

</body>
</html>
