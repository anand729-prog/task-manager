<?php
$conn = new mysqli("localhost", "root", "", "task_manager", 3306);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
session_start();
?>