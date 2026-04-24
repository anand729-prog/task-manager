<?php include '../config/db.php';
$uid=$_SESSION['user'];
$res=$conn->query("SELECT * FROM tasks WHERE user_id=$uid");

while($row=$res->fetch_assoc()){
$statusClass = $row['status'] == 'completed' ? 'completed' : '';

echo "
<li class='task-card $statusClass'>
  <span><strong>{$row['title']}</strong></span>
  
  <div class='actions'>
    <button onclick='toggleStatus({$row['id']}, \"{$row['status']}\")'>
      {$row['status']}
    </button>
    <button onclick='openEditModal({$row['id']}, \"{$row['title']}\")'>Edit</button>
    <button onclick='deleteTask({$row['id']})'>Delete</button>
  </div>
</li>
";
}
?>