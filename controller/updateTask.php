<?php
session_start();
include_once("../database/env.php");

// Get form data
$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$deadline = $_POST['deadline'];
$status = $_POST['status'];
$errors = [];

// Validation (same as HwStore.php)
if(empty($title)){
    $errors["title-error"] = "Title is required.";
} else if (strlen($title)<3 || strlen($title)>60){
    $errors["title-error"] = "Title must be between 3 and 60 characters.";
}

if(strlen($description)>200){
    $errors["description-error"] = "Description must not exceed 200 characters.";
}

$todayDate = strtotime(date("Y-m-d"));
$datelineDate = strtotime($deadline);
if($datelineDate < $todayDate){
    $errors["deadline-error"] = "Deadline cannot be in the past.";
}

// If errors exist, redirect back to edit page
if(count($errors) > 0) {
    $_SESSION["form_errors"] = $errors;
    $_SESSION["old_data"] = $_POST;
    header("Location:../edit-task.php?id=$id");  // path পরিবর্তন করুন
    exit();
}

// Update query
$query = "UPDATE tasks SET 
          title = '$title',
          description = '$description',
          deadline = '$deadline',
          status = '$status'
          WHERE id = '$id'";

$result = mysqli_query($db, $query);

if($result){
    $_SESSION["msg"] = [
        "icon" => "success",
        "text" => "Task updated successfully!"
    ];
    header("Location:../all-task.php");
} else {
    $_SESSION["msg"] = [
        "icon" => "error",
        "text" => "Failed to update task. Please try again."
    ];
    header("Location:../edit-task.php?id=$id");  // path পরিবর্তন করুন
}
?>