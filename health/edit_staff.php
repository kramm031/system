<?php
// edit_staff.php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

$id = intval($_GET['id'] ?? 0);
$row = $conn->query("SELECT * FROM staffs WHERE id=$id")->fetch_assoc();
if(!$row){ header('Location: staffs.php'); exit; }

if(isset($_POST['update'])){
    $name = $conn->real_escape_string($_POST['name']);
    $age = intval($_POST['age']);
    $position = $conn->real_escape_string($_POST['position']);
    $conn->query("UPDATE staffs SET name='$name', age='$age', position='$position' WHERE id=$id");
    header('Location: staffs.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Staff</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
  <h2>Edit Staff</h2>
  <form method="post" style="max-width:480px">
    <label>Name</label>
    <input name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
    <label>Age</label>
    <input name="age" type="number" value="<?= htmlspecialchars($row['age']) ?>">
    <label>Position</label>
    <select name="position">
      <option <?= $row['position']=='Admin'?'selected':'' ?>>Admin</option>
      <option <?= $row['position']=='Doctor'?'selected':'' ?>>Doctor</option>
      <option <?= $row['position']=='Nurse'?'selected':'' ?>>Nurse</option>
      <option <?= $row['position']=='Midwife'?'selected':'' ?>>Midwife</option>
    </select>
    <div style="margin-top:12px">
      <button class="btn" type="submit" name="update">Update</button>
      <a href="staffs.php" style="margin-left:8px">Cancel</a>
    </div>
  </form>
</div>

</body>
</html>
