<?php

include "config.php";

$result=$conn->query("SELECT * FROM tasks");
?>

<!DOCTYPE html>
<html>
<head>
    <title>To DO List</title>
</head>
<body>
    <h1>MY To-Do List</h1>

    <form action="add.php" method="POST">
        <input type="text" name="task" placeholder="Enter a task" required>
        <button type="submit">Add Task</button>
    </form>
    #this is php project
    #This is a feature
    #This is a charlie file

    <h2>Tasks</h2>
    
    <?php

    while ($row=$result->fetch_assoc()){
        echo $row["id"]."-";
        echo $row["task"]."-";
        echo $row["status"];
        echo " <a href='edit.php?id=" .$row["id"] ."'> Edit </a>";
        echo " <a href='delete.php?id=" .$row["id"] ."'> Delete </a>";
        echo "<br><br>";
    }
    ?>
    
</body>
</html>
