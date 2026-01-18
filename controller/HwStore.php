<?php
session_start();

$title = $_REQUEST["title"];
$description = $_REQUEST["description"];
$deadline = $_REQUEST["deadline"];
$errors = [];
$todayDate = strtotime(date("Y-m-d"));
$datelineDate = strtotime($deadline);



if(empty($title)){                                               
    $errors["title-error"] = "Title is required.";
} else if (strlen($title)<3 || strlen($title)>60){
    $errors["title-error"] = "Title must be between 3 and 60 characters.";
}

if(strlen($description)>200){
    $errors["description-error"] = "Description must not exceed 200 characters.";
}

if($datelineDate < $todayDate){
    $errors["deadline-error"] = "Deadline cannot be in the past.";
}

print_r(value: count($errors));

// **If got any errors, redirect back to index.php with errors and old inputs
if(count($errors)>0) {
    $_SESSION["form_errors"] = $errors;
    $_SESSION["old_data"] = $_REQUEST;
// Build the query string
    header("Location:../index.php");
} else {
    // If no errors, store the data into the database
    include_once "../database/env.php";
    $query = "INSERT INTO `tasks`(`title`, `description`, `deadline`) VALUES ('$title','$description','$deadline')";
    $res = mysqli_query($db, $query);
    if($res){
        $_SESSION["msg"] = [
            "icon" => "success",
            "text" => "Task added successfully."
        ];
        header("Location:../all-task.php");
    } else {
        $_SESSION["msg"] = [
            "icon" => "error",
            "text" => "Failed to add task. Please try again."
        ];
        header("Location:../index.php");
    }
    
}