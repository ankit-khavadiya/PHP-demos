<?php

include '../../conn.php';
$id = $_GET['updateid'];
$sql = "select * from product where id = '$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if($row==NULL){
    header("location:add.php");
}
$sql = "select product.name AS product_name,product.image AS image_name,category.name AS category_name from product inner join category on product.c_id=category.id where product.id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$p_name = $row['product_name'];
$c_name = $row['category_name'];
$i_name = $row['image_name'];

if(isset($_POST['add'])) {
    $name = $_POST['p_name'];
    $c_id = $_POST['c_name'];
    $invalid_format2 = false;
    $image_paths = [];
    $sql = "select name from product where name='$name' AND id !='$id'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $product_ex= "Product already exists!";
    } else {
        if($c_id=="default_value"){
            $select_c = "select category please";
        }else {
            $image_names = $_FILES['image_name']['name'];
            foreach ($image_names as $key => $image_name) {
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                if ($ext == "jpg" || $ext == "png" || $ext == "jpeg") {
                    $image_tmp = $_FILES['image_name']['tmp_name'][$key];
                    $image_name = 'img_' . date('mdYHis', time()) . rand(0, 999) . '.' . $ext;
                    $image_path = "upload/" . $image_name;
                    if (move_uploaded_file($image_tmp, $image_path)) {
                        $sql = "select image from product where id='$id'";
                        $oldimage = mysqli_query($conn, $sql);
                        $row = mysqli_fetch_all($oldimage);
                        foreach ($row as $image) {
                            $oldimage_row = implode(",", $image);
                            $image_name1 = "upload/" . $oldimage_row;
                            unlink($image_name1);
                        }
                        $image_paths[] = $image_name;
                    }
                } else {
                    $invalid_format2 = true;
                    break;
                }
            }
            if (!empty($image_paths) && $invalid_format2 == false) {
                $image_path = implode(',', $image_paths);
                $sql = "update product set name='$name',c_id='$c_id', image = '$image_path' where id='$id'";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    header('location:add.php');
                }
            } else {
                $invalid_format2 = "Invalid format of image! insert only jpg or png or jpeg format";
            }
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
            <h1 class = "mt-3">Update Product</h1>
            <div class="card">
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="product_name" class="form-label">Product name</label>
                            <input type="text" class="form-control" id="username" name="p_name" value="<?php echo $p_name ?>" required>
                            <p class="text-danger"><?php if(isset($product_ex)){ echo $product_ex;} ?></p>
                        </div>
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category name</label>
                            <select class="form-select" aria-label="Default select example" name="c_name">
                                <option selected><?php echo $c_name ?></option>
                                    <?php
                                    $sql = "SELECT * from category";
                                    $result = mysqli_query($conn,$sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                    }
                                    ?>
                            </select>
                            <p class="text-danger"><?php if(isset($select_c)){ echo $select_c;} ?></p>
                        </div>
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Multiple files input example</label>
                            <input class="form-control" type="file" accept="image/jpeg,image/png"  id="formFileMultiple" name="image_name[]" multiple>
                            <p><?php echo $i_name; ?></p>
                            <p class="text-danger"><?php if(isset($invalid_format2)){ echo $invalid_format2;} ?></p>
                        </div>
                        <br>
                        <button type="add_category" class="btn btn-primary" name="add">Update category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>