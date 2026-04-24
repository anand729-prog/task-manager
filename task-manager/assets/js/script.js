$(document).ready(function(){

  function loadTasks(){
    $("#taskList").load("api/fetch_tasks.php");
  }

  loadTasks();

  $("#addTask").click(function(){
    let task = $("#taskInput").val();

    if(task.trim() === ""){
      alert("Enter a task");
      return;
    }

    $.post("api/add_task.php",{title:task},function(){
      loadTasks();
      $("#taskInput").val("");
    });
  });

});

// 👇 MAKE FUNCTIONS GLOBAL (attach to window)

window.deleteTask = function(id){
  $.post("api/delete_task.php",{id:id},function(){
    $("#taskList").load("api/fetch_tasks.php");
  });
}

window.toggleStatus = function(id, status){
  $.post("api/toggle_status.php",{id:id,status:status},function(){
    $("#taskList").load("api/fetch_tasks.php");
  });
}

window.openEditModal = function(id, title){
  $("#editId").val(id);
  $("#editTitle").val(title);
  $("#editModal").show();
}

window.closeModal = function(){
  $("#editModal").hide();
}

window.updateTask = function(){
  let id=$("#editId").val();
  let title=$("#editTitle").val();

  $.post("api/update_task.php",{id:id,title:title},function(){
    $("#taskList").load("api/fetch_tasks.php");
    closeModal();
  });
}