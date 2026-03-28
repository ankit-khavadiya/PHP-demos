<?php

    include '../../conn.php';
    if(isset($_POST['add'])){
        $name = $_POST['c_name'];

        $sql = "select * from category where name='$name'";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){
            echo "<script>alert('Category already exists!');</script>";
        }else{
            $sql = "INSERT INTO category(name) VALUES ('$name')";
            $result = mysqli_query($conn, $sql);
            if($result){
                header('location:add.php');
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <?php include 'header.php';?>
        <div class="col-md-12">
            <h1 class = "mt-3">Add Category</h1>
            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category name</label>
                            <input type="text" class="form-control" id="username" name="c_name" required>
                        </div
                        <br>
                        <button type="add_category" class="btn btn-primary" name="add">Add category</button>
                    </form>
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">action</th>
                        </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "select * from category order by id ASC ";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo " <td>".$row['id']."</td> ";
                                echo " <td>".$row['name']."</td> ";
                                echo "<td><button class='btn btn-primary'><a href='update.php?updateid=" . $row['id'] . "' class='text-light'>Update</a></button></td>";
                                echo "<td><button class='btn btn-danger'><a href='delete.php?deleteid=" . $row['id'] . "' class='text-light'>Delete</a></button></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
