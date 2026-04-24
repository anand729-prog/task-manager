<?php include 'config/db.php'; ?>
<?php include 'includes/header.php'; ?>

<div class="container">

  <!-- Sidebar -->
  <aside class="sidebar">
    <h2>TaskApp</h2>
    <a href="#">Dashboard</a>
    <a href="#">Tasks</a>
    <a href="logout.php">Logout</a>
  </aside>

  <!-- Main Content -->
  <main class="main">

    <div class="topbar">
      <h2>Task Dashboard</h2>
    </div>

    <div class="task-input">
      <input id="taskInput" placeholder="Enter your task...">
      <button id="addTask">Add Task</button>
    </div>

    <ul id="taskList"></ul>

  </main>

</div>

<!-- Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <h3>Edit Task</h3>
    <input type="hidden" id="editId">
    <input id="editTitle">
    <button onclick="updateTask()">Update</button>
    <button onclick="closeModal()">Cancel</button>
  </div>
</div>

<script src="assets/js/script.js"></script>
<?php include 'includes/footer.php'; ?>