<?php
require "connection.php";

if (isset($_POST['delete_task'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM tasks WHERE id = $id";
    mysqli_query($connection, $sql);
    header("location:index.php");
}
