<?php
include 'config/db.php';
if(isset($_POST['reg'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    // basic duplicate check
    $chk = $conn->query("SELECT id FROM staff WHERE email='$email' LIMIT 1");
    if($chk && $chk->num_rows){ $err = 'Email already registered.'; }
    else {
        $conn->query("INSERT INTO staff (name,email,password) VALUES ('$name','$email','$password')");
        header('Location: login.php');
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register - Clinic</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div class="form-center card">
    <h2>Create Staff Account</h2>
    <form method="post">
      <input name="name" placeholder="Full name" required>
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button name="reg" class="btn" type="submit">Register</button>
    </form>
    <p class="small"><a href="login.php">Back to login</a></p>
    <p class="error"><?= $err ?? '' ?></p>
  </div>
</body>
</html>
