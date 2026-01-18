<?php

$hostName = "localhost";
$dbUserName ="root";
$dbUserPassword ="";
$dbName ="task_management";


try{
    $db= mysqli_connect($hostName, $dbUserName, $dbUserPassword, $dbName);
}
catch(Exception $errors){
    echo "Database count not be connected" . $errors->getMessage();
    exit();
}