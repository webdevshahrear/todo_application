<?php
session_start();
include_once("../database/env.php");
$id = $_REQUEST["id"];
$query = " DELETE FROM `tasks` WHERE id = '$id'";
$result = mysqli_query($db, $query);

 if($result){
        $_SESSION["msg"] = [
            "icon" => "success",
            "text" => "Task deleted successfully."
        ];
        header("Location:../all-task.php");
    } else {
        $_SESSION["msg"] = [
            "icon" => "error",
            "text" => "Failed to add task. Please try again."
        ];
        header("Location:../index.php");
    }