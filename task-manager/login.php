<?php include 'config/db.php'; ?>

<link rel="stylesheet" href="assets/css/auth.css">

<div class="auth-container">
  <h2>Login</h2>

  <form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
  </form>

  <p>Don't have an account? <a href="register.php">Register</a></p>
</div>

<?php
if(isset($_POST['login'])){
  $e=$_POST['email'];
  $p=$_POST['password'];

  $res=$conn->query("SELECT * FROM users WHERE email='$e'");
  $user=$res->fetch_assoc();

  if($user && password_verify($p,$user['password'])){
    $_SESSION['user']=$user['id'];
    header("Location: index.php");
  } else {
    echo "<p style='color:red;text-align:center;'>Invalid login</p>";
  }
}
?>