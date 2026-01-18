<!-- **Header Start** -->
<?php
// session_start();
 include_once 'layouts/header.php'; 
//  echo"<pre>";
//   print_r( $_SESSION);

 ?>
<!-- **Header End** -->

<main>
<div class="container">
  <div class="row">
    <div class="col-lg-5 mx-auto mt-5">
      <div class="card">
        <div class="card-header text-center">
          <h2>Add new Task</h2>
        </div>
        <div class="card-body">
          <form action="./controller/HwStore.php" method="get">
            <div class="form-group mb-3">
              <label class="mb-2" for="title">Task Title</label>
              <input value="<?= $_SESSION['old_data']['title']?? null; ?>" type="text" name="title" class="form-control" id="title" placeholder="Type your task title here">
              <span class="text-danger"><?= $_SESSION['form_errors']['title-error']?? null ?></span>
            </div>
            <div class="form-group mb-3">
              <label class="mb-2" for="description">Task Description</label>
              <input value="<?= $_SESSION['old_data']['description']?? null; ?>" type="text-area" name="description"  class="form-control" id="description" placeholder="Type your task description here">
              <span class="text-danger"><?= $_SESSION['form_errors']['description-error']?? null ?></span>
            </div>
            <div class="form-group mb-3">
              <label class="mb-2" for="deadline">Deadline</label>
              <input value="<?= $_SESSION['old_data']['deadline']?? null; ?>" type="date" name="deadline" class="form-control" id="deadline" placeholder="Enter Deadline">
              <span class="text-danger"><?= $_SESSION['form_errors']['deadline-error']?? null?></span>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</main>

<!-- **Footer Start** -->
<?php
 include_once 'layouts/footer.php'; 
 session_unset();
 ?>
<!-- **Footer End** -->