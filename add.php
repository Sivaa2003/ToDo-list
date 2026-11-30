<?php

include "config.php";

if(isset($_POST["task"])){

$task =$_POST["task"];

$sql="INSERT INTO tasks (task) VALUES ('$task')";

if($conn->query($sql) ===TRUE){
    echo "Task added successfully!";
    echo "<br><a href='index.php'>Go Back</a>";
}else{
    echo "Error:" .$conn->error;
}
}
?>