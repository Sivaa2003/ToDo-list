<?php

error_reporting(E_ALL);
ini_set('display_error',1);

$conn=new mysqli("localhost","root","","todo_db");
if($conn->connect_error){
    die("Database connection failed :" .$conn->connect_error);
    
}
?>