<!-- **Header Start** -->
<?php
session_start();
include_once '../layouts/header.php';  
include_once '../database/env.php';   

// Get task ID from URL
$id = $_GET['id'];

// Fetch the task from database
$query = "SELECT * FROM tasks WHERE id = '$id'";
$result = mysqli_query($db, $query);
$task = mysqli_fetch_assoc($result);

// If task not found, redirect back
if (!$task) {
    $_SESSION['msg'] = [
        'icon' => 'error',
        'text' => 'Task not found!'
    ];
    header('Location: ../all-task.php');  // all-task.php
    exit();
}
?>
<!-- **Header End** -->

<main>
<div class="container">
  <div class="row">
    <div class="col-lg-5 mx-auto mt-5">
      <div class="card">
        <div class="card-header text-center">
          <h2>Edit Task</h2>
        </div>
        <div class="card-body">
          <form action="./controller/updateTask.php" method="POST">  
            <!-- Hidden input for task ID -->
            <input type="hidden" name="id" value="<?= $task['id'] ?>">
            
            <div class="form-group mb-3">
              <label class="mb-2" for="title">Task Title</label>
              <input value="<?= htmlspecialchars($task['title'] ?? '') ?>" 
                     type="text" 
                     name="title" 
                     class="form-control" 
                     id="title" 
                     placeholder="Type your task title here">
              <span class="text-danger"><?= $_SESSION['form_errors']['title-error'] ?? '' ?></span>
            </div>
            
            <div class="form-group mb-3">
              <label class="mb-2" for="description">Task Description</label>
              <textarea name="description" class="form-control" id="description" 
                        placeholder="Type your task description here" 
                        rows="3"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
              <span class="text-danger"><?= $_SESSION['form_errors']['description-error'] ?? '' ?></span>
            </div>
            
            <div class="form-group mb-3">
              <label class="mb-2" for="deadline">Deadline</label>
              <input value="<?= $task['deadline'] ?? '' ?>" 
                     type="date" 
                     name="deadline" 
                     class="form-control" 
                     id="deadline">
              <span class="text-danger"><?= $_SESSION['form_errors']['deadline-error'] ?? '' ?></span>
            </div>
            
            <div class="form-group mb-3">
              <label class="mb-2 me-3" for="status">Status:</label>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="pending" 
                       value="0" <?= !$task['status'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="pending">Pending</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="status" id="completed" 
                       value="1" <?= $task['status'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="completed">Completed</label>
              </div>
            </div>
            
            <div class="d-flex justify-content-between">
              <a href="../all-task.php" class="btn btn-secondary">Cancel</a>  
              <button type="submit" class="btn btn-primary">Update Task</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</main>

<!-- **Footer Start** -->
<?php
include_once '../layouts/footer.php';
?>
<!-- **Footer End** -->