<?php

require "connection.php";
$id = $_GET['id'];
if (isset($id)) {
    $sql_fetch_task = "SELECT * FROM tasks WHERE id = $id ";
    $result = mysqli_query($connection, $sql_fetch_task);
    $task = mysqli_fetch_assoc($result); // جلب البيانات من الجدول وتخزينهم في متغير علشان اعرف استخدمهم تحت
    if (mysqli_num_rows($result) == 0) {
        header("location:index.php");
        exit();
    }
}

if (isset($_POST["update_task"])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql_update_task = "UPDATE tasks SET name ='$name' , description = '$description' WHERE id = $id";
    mysqli_query($connection, $sql_update_task);
    header("location:index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <form method="post">
        <input type="text" name="name" id="name" value="<?= $task['name']; ?>" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
        <textarea class="form-control" name="description" id="description"> <?= $task['description'] ;?></textarea>

        <button type="submit" name="update_task">update_task</button>

    </form>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>

</html>