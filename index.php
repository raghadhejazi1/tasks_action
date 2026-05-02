<?php
require "connection.php";
// add task to the database
if (isset($_POST['add_task'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    $sql = "INSERT INTO tasks VALUES(null , '$name' , '$description')";
    mysqli_query($connection, $sql);
    header("location:index.php");
}

// show all rows in database
$sql = "SELECT * FROM tasks";
$result  = mysqli_query($connection, $sql);



?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container mt-4 ">
        <form method="post">
            <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">Name of task</label>
                <input type="text" name="name" class="form-control" id="exampleFormControlInput1">
            </div>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
                <textarea name="description" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
            </div>
            <button type="submit" name="add_task" class="btn btn-primary">Add new task</button>

        </form>

        <table class="table mt-5">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Name of task</th>
                    <!-- <th scope="col">task description</th> -->
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($rows = mysqli_fetch_assoc($result)) {
                ?>
                    <tr>
                        <!-- // id number  -->
                        <th scope="row"><?= $i++ ?></th>
                        <td><?= $rows['name']; ?></td>
                        <!-- <td><?= $rows['description'] ?></td> -->
                        <td>
                            <a href="show_task.php?id=<?= $rows['id']; ?>" class="btn btn-primary btn-sm">show</a>

                            <a href="update_task.php?id=<?= $rows['id'] ?>" class="btn btn-primary btn-sm">update</a>
                            <form action="delete_task.php" method="post">
                                <input type="hidden" name="id" value="<?= $rows['id'] ?>">
                                <button type="submit" name="delete_task" class="btn btn-primary btn-sm">delete</button>
                            </form>
                        </td>
                    </tr>

                <?php } ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>