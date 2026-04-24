<?php 
include '../config/db.php';

if(isset($_POST['title'])){
  $title = $_POST['title'];
  $uid = $_SESSION['user'];

  $conn->query("INSERT INTO tasks(user_id, title) VALUES('$uid','$title')");
}
?>