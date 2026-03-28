<?php
include '../../conn.php';
if(isset($_POST['add'])){
    $name = $_POST['p_name'];
    $c_id = $_POST['c_name'];
    $product_ex = $invalid_format2 = "";

    $issError = false;
    if (isset($name) && empty($name)) {
        $issError = true;
        $product_ex = "The name field is required.";
    }

    if (isset($c_id) && empty($c_id)) {
        $issError = true;
        $invalid_format2 = "The category field is required.";
    }

    $sql1 = "select * from category where id = '$c_id'";
    $result1 = mysqli_query($conn, $sql1);
    $row1 = mysqli_fetch_assoc($result1);
    if($row1==NULL){
        $issError = true;
        $invalid_format3 = "Selected category is invalid! please select valid category.";
    }
    $max_image_size = 2 * 1024 * 1024;
    $image_sizes = $_FILES['image_name']['size'];
    foreach ($image_sizes as $image_size){
        if($image_size < $max_image_size){
            $image_names = $_FILES["image_name"]["name"];
            foreach ($image_names as $image_name) {
                $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
                if($image_ext != "jpg" && $image_ext != "png" && $image_ext != "jpeg" && $image_ext != "gif" ) {
                    $issError = true;
                    $invalid_format4 = "Invalid format of image! insert only jpg or png or jpeg format";
                }
            }
        }else{
            $issError = true;
            $invalid_size = "Image size must be less than 2mb";
        }
    }

    if (!$issError){
        $invalid_format2 = false;
        $image_paths=[];
        $image_names = $_FILES["image_name"]["name"];
        foreach ($image_names as $key => $image_name) {
            $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
            if ($image_ext == "jpg" || $image_ext == "png") {
                $image_tmp = $_FILES["image_name"]["tmp_name"][$key];
                if (!is_dir("upload")) {
                    mkdir("upload");
                }
                $image_name = "img_" . date('mdYHis', time()) . rand(0, 999) . "." . $image_ext;
                $image_path = "upload/$image_name";
                if (move_uploaded_file($image_tmp, $image_path)) {
                    $image_paths[] = $image_name;
                } else {
                    $invalid_format1 = "Failed to upload image!";
                }

            } else {
                $invalid_format2 = true;
                break;
            }
        }

        if(!empty($image_paths)){
            $image_path = implode(',',$image_paths);

            $sql = "INSERT INTO product(name,c_id,image) VALUES ('$name','$c_id','$image_path')";
            $result = mysqli_query($conn, $sql);
            if($result){
                header('location:add.php');
            }

        }else{
            $invalid_format2 = "Invalid format of image! insert only jpg or png or jpeg format";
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
            <h1 class = "mt-3">Add Product</h1>
            <div class="card">
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data" >
                       <div class="mb-3">
                            <label for="product_name" class="form-label">Product name</label>
                            <input type="text" class="form-control" id="username" name="p_name" value="<?php if(isset($name)){ echo $name; } ?>" required>
                            <p class="text-danger"><?php if(isset($product_ex)){ echo $product_ex;} ?></p>
                        </div>
                        <div class="mb-3">
                            <label for="category_name" class="form-label">Category name</label>
                            <select class="form-select" aria-label="Default select example" name="c_name">
                                <option selected disabled>--:please select your category:--</option>
                                <?php
                                    $sql = "SELECT * from category";
                                    $result = mysqli_query($conn,$sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<option value='".$row['id']."'>".$row['name']."</option>";
                                }
                                ?>
                            </select>
                            <p class="text-danger"><?php if(isset($select_c) && isset($invalid_format3)){ echo ($select_c or $invalid_format3);} ?></p>
                            <p class="text-danger"><?php if(isset($invalid_format3)){ echo  $invalid_format3;} ?></p>
                        </div>
                        <div class="mb-3">
                            <label for="formFileMultiple" class="form-label">Multiple files input example</label>
                            <input class="form-control" type="file" accept="image/jpeg,image/png" id="formFileMultiple" name="image_name[]" multiple>
                            <p class="text-danger"><?php if(isset($invalid_format2)){ echo $invalid_format2;} ?></p>
                            <p class="text-danger"><?php if(isset($invalid_format4)){ echo $invalid_format4;} ?></p>
                            <p class="text-danger"><?php if(isset($invalid_size)){ echo $invalid_size;} ?></p>
                        </div>
                        <br>
                        <button type="add_category" class="btn btn-primary" name="add">Add category</button>
                    </form>
                    <table class="table">
                        <thead>
                        <tr>
                            <th scope="col">id</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Images</th>
                            <th scope="col">action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                            $sql = "select product.id,product.name AS product_name,product.image,category.name AS category_name from product LEFT JOIN category on (product.c_id=category.id or product.c_id = NULL)";
                            $result = mysqli_query($conn, $sql);
                            $rows =  mysqli_fetch_all($result , true);
                            foreach($rows as $row) {
                                echo "<tr>";
                                echo "<td>".$row['id']."</td> ";
                                echo "<td>".$row['product_name']."</td> ";
                                echo "<td>".$row['category_name']."</td>";
                                echo "<td>";
                                $images = explode(",",$row['image']);
                                foreach($images as $image) {
                                    echo "<image src='upload/".$image."' width='100' height='100'>";
                                }
                                echo "</td>";
                                echo "<td><button class='btn btn-primary'><a href='update.php?updateid=". $row['id'] ."' class='text-light'>Update</a></button>";
                                echo "<button class='btn btn-danger'><a href='delete.php?deleteid=". $row['id'] ."' class='text-light'>Delete</a></button></td>";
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
