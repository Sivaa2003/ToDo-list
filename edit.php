<?php

include "config.php";

$id=$_GET["id"];
if(isset($_POST["update"])){
    $task=$_POST["task"];
    $sql="UPDATE tasks SET task ='$task' WHERE id=$id";

    if($conn->query($sql)===TRUE){
        echo "Task added successfully!";
    echo "<br><a href='index.php'>Go Back</a>";
        
    }else{
        echo "Error :" .$conn->error;
        }
}else{
    $result=$conn->query("SELECT * FROM tasks WHERE id=$id");
    $row=$result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
</head>
<body>
    <h1>Edit Task</h1>
    <form method="POST">
        <input 
        type="text"
        name="task"
        value="<?php echo $row['task']; ?>"required>

        <button type="submit" name="update">Update</button>
    </form>
     
</body>
</html>

