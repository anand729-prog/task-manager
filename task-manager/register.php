<?php include 'config/db.php'; ?>

<link rel="stylesheet" href="assets/css/auth.css">

<div class="auth-container">
  <h2>Register</h2>

  <form method="POST">
    <input name="username" placeholder="Username" required>
    <input name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
  </form>

  <p>Already have an account? <a href="login.php">Login</a></p>
</div>

<?php
if(isset($_POST['register'])){
  $u=$_POST['username'];
  $e=$_POST['email'];
  $p=password_hash($_POST['password'], PASSWORD_DEFAULT);

  $conn->query("INSERT INTO users(username,email,password) VALUES('$u','$e','$p')");
  echo "<p style='color:green;text-align:center;'>Registered successfully</p>";
}
?>