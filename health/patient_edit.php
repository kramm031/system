<?php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

$id = intval($_GET['id'] ?? 0);
$row = $conn->query("SELECT * FROM patients WHERE id=$id")->fetch_assoc();
if(!$row) { header('Location: patients.php'); exit; }

if(isset($_POST['update'])){
    $name = $conn->real_escape_string($_POST['name']);
    $age  = $conn->real_escape_string($_POST['age']);
    $conn->query("UPDATE patients SET name='$name', age='$age' WHERE id=$id");
    header('Location: patients.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Patient</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'sidebar.php'; ?>
  <div class="content">
    <h2>Edit Patient</h2>
    <form method="post">
      <input name="name" value="<?= htmlspecialchars($row['name']) ?>" required>
      <input name="age" value="<?= htmlspecialchars($row['age']) ?>" required>
      <button name="update" class="btn" type="submit">Update</button>
    </form>
  </div>
</body>
</html>
