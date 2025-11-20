<?php
session_start();
include 'config/db.php';

if(isset($_POST['login'])){
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $q = $conn->query("SELECT * FROM staff WHERE email='$email' AND password='$password' LIMIT 1");
    if($q && $q->num_rows){
        $_SESSION['staff'] = $q->fetch_assoc();
        header('Location: dashboard.php');
        exit;
    } else {
        $err = "Wrong email or password.";
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login - Clinic</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
  <div class="form-center card">
    <h2>Staff Login</h2>
    <form method="post">
      <input name="email" type="email" placeholder="Email" required>
      <input name="password" type="password" placeholder="Password" required>
      <button name="login" type="submit" class="btn">Login</button>
    </form>
    <p class="small">No account? <a href="register.php">Register</a></p>
    <p class="error"><?= $err ?? '' ?></p>
  </div>
</body>
</html>
