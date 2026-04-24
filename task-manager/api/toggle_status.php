<?php 
include '../config/db.php';

$id = $_POST['id'];
$status = $_POST['status'];

$newStatus = $status == 'pending' ? 'completed' : 'pending';

$conn->query("UPDATE tasks SET status='$newStatus' WHERE id=$id");
?>