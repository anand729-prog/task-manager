<?php include '../config/db.php';
$id=$_POST['id'];
$title=$_POST['title'];
$conn->query("UPDATE tasks SET title='$title' WHERE id=$id");
?>