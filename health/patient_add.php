<?php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

if(isset($_POST['save'])){
    $name = $conn->real_escape_string($_POST['name']);
    $age  = $conn->real_escape_string($_POST['age']);
    $conn->query("INSERT INTO patients (name,age) VALUES ('$name','$age')");
    header('Location: patients.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Patient</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'sidebar.php'; ?>
  <div class="content">
    <h2>Add Patient</h2>
    <form method="post">
      <input name="name" placeholder="Full name" required>
      <input name="age" placeholder="Age (e.g. 27 or 30 weeks)" required>
      <button name="save" class="btn" type="submit">Save Patient</button>
    </form>
  </div>
</div>
</body>
</html>
