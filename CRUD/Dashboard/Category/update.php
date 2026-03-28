<?php

include '../../conn.php';
$id = $_GET['updateid'];
$sql = "select * from category where id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if($row==NULL)
{
    header("location:add.php");
}
$c_name = $row['name'];

if(isset($_POST['update'])){
    $id = $_GET['updateid'];
    $name = $_POST['c_name'];
    $sql = "select * from category where name='$name' AND id !='$id'";
    $result = mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){
        echo "<script>alert('Category already exists!');</script>";
    }else{
        $sql = "update category set name='$name' where id='$id'";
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
        <?php include '../header.php';?>
        <div class="col-md-12">
            <h1 class = "mt-3">Update Category</h1>
            <div class="card">
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category name</label>
                            <input type="text" class="form-control" id="username" name="c_name" value="<?php echo $c_name;?>" required>
                        </div
                        <br>
                        <button type="add_category" class="btn btn-primary" name="update">Update category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
