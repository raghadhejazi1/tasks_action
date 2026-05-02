<?php
require "connection.php";

$id = $_GET['id'];

if(isset($id)){

    $sql_fetch_task = "SELECT * FROM tasks WHERE id = $id";
    $result = mysqli_query($connection , $sql_fetch_task);
    $task = mysqli_fetch_assoc($result);
    if(mysqli_num_rows($result)==0){
        header("location:notfound.php");
        exit();
    }

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 
<h1>task name <?php echo $task['name'];?></h1>
<p>task description <?php echo $task['description'] ;?></p>

</body>
</html>
