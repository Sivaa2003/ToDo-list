<?php

include "config.php";

$id=$_GET["id"];
$sql="DELETE FROM tasks WHERE id=$id";

if($conn->query($sql) ===TRUE){
    echo "Task deleted successfully!";
    echo "<br><a href='index.php'>Go Back</a>";
    
}else{
    echo "Error :" .$conn->error;
}

?>