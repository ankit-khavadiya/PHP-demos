<?php

include '../conn.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

class Crud
{
    public $conn;

    function __construct($conn){
        $this->conn = $conn;
    }

//    for message response
    function sendResponse($statusCode,$message,$data = [])
    {
        header("Content-Type: application/json");

        http_response_code($statusCode);
        $response = json_encode([
            'success' => ($statusCode == 200),
            'message' => $message,
            'data' => $data,
        ]);
        echo $response;
        exit();
    }

//    Show category in option tag
    function categoryShow()
    {
        $sql = "SELECT * FROM category";
        $result = mysqli_query($this->conn,$sql);
        $categories = [];
        if($result){
            while ($row = mysqli_fetch_assoc($result)) {
                $categories[] = $row;
            }
            $this->sendResponse(200, 'Category list successfully!', $categories);
        }else{
            $this->sendResponse(500, 'Something went wrong!');
        }
    }


//    display product

    function display(){
        $sql = "select product.id,product.name AS product_name,product.image,category.name AS category_name from product LEFT JOIN category on product.c_id=category.id";
        $result = mysqli_query($this->conn, $sql);
        $products = [];
        if($result){
            while($row = mysqli_fetch_assoc($result)){
                $products[] = $row;
            }
            $this->sendResponse(200,"Product list successfully!",$products);
        }else{
            $this->sendResponse(500,"Fail",$products);
        }
    }


//    insert product

    function insert($name,$c_id)
    {
        if (isset($name) && empty($name)) {
            $this->sendResponse(400,"The name field is required.",1);
        }

        if (isset($c_id) && empty($c_id)) {
            $this->sendResponse(400,"The category field is required.",2);
        }

        $sql1 = "select * from category where id = '$c_id'";
        $result1 = mysqli_query($this->conn, $sql1);
        $row1 = mysqli_fetch_assoc($result1);
        if($row1==NULL){
            $this->sendResponse(400,"Selected category is invalid! please select valid category.");
        }
        $max_image_size = 2 * 1024 * 1024;
        $image_sizes = $_FILES['image_name']['size'];
        foreach ($image_sizes as $image_size){
            if(!empty($image_size)) {
                if ($image_size < $max_image_size) {
                    $image_names = $_FILES["image_name"]["name"];
                    foreach ($image_names as $image_name) {
                        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
                        if ($image_ext != "jpg" && $image_ext != "png" && $image_ext != "jpeg" && $image_ext != "gif") {
                            $this->sendResponse(400, "Invalid format of image! insert only jpg or png or jpeg format");
                        }
                    }
                } else {
                    $this->sendResponse(400, "Image size must be less than 2mb");
                }
            }else{
                $this->sendResponse(400, "please select image file",3);
            }
        }
        $sql = "select * from product where name='$name'";
        $result = mysqli_query($this->conn,$sql);
        if(mysqli_num_rows($result)>0){
            $this->sendResponse(400,'Product already exists!');
        }
        $image_paths=[];
        $image_names = $_FILES["image_name"]["name"];
        foreach ($image_names as $key => $image_name) {
            $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
            if ($image_ext == "jpg" || $image_ext == "png") {
                $image_tmp = $_FILES["image_name"]["tmp_name"][$key];
                $image_name = "img_" . date('mdYHis', time()) . rand(0, 999) . "." . $image_ext;
                $image_path = "../../View/asset/upload/$image_name";
                if (move_uploaded_file($image_tmp, $image_path)) {
                    $image_paths[] = $image_name;
                } else {
                    $this->sendResponse(400,"Failed to upload image!");
                }

            } else {
                $this->sendResponse(400,"Invalid format of image!");
                break;
            }
        }

        if(!empty($image_paths)){
            $image_path = implode(',',$image_paths);
            $sql = "INSERT INTO product(name,c_id,image) VALUES ('$name','$c_id','$image_path')";
            $result = mysqli_query($this->conn, $sql);
            if ($result) {
                $this->sendResponse(200, "Product added successfully!");
            } else {
                $this->sendResponse(400, "Something went wrong!");
            }
        }else{
            $invalid_format2 = "Invalid format of image! insert only jpg or png or jpeg format";
            $this->sendResponse(400,$invalid_format2);
        }
    }


//    delete product

    function delete($id)
    {
        $sql = "select image from product where id = '$id'";
        $result = mysqli_query($this->conn, $sql);
        $rows = mysqli_fetch_all($result,true);
        foreach ($rows as $row){
            $image = $row['image'];
            $images = "../../View/asset/upload/$image";
            if(file_exists($images)){
                unlink($images);
            }
        }
        $sql = "DELETE FROM product WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        if($result){
            $this->sendResponse(200,"Product deleted successfully!");
        }else{
            $this->sendResponse(400,"Product not delete Something went wrong!");
        }
    }


//    show specific id data in update modal

    function update($id){
        $sql = "select product.name AS product_name,product.image AS image_name,product.c_id AS category_id,category.name AS category_name from product inner join category on product.c_id=category.id where product.id='$id'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if($row>0){
            $products[] = $row;
            $this->sendResponse(200, 'Modal open successfully!', $products);
        }else{
            $this->sendResponse(500, 'Something went wrong!');
        }
    }


//    Update data
    function updatedata($eid) {
        $name = $_POST['p_name'];
        $c_id = $_POST['c_name'];
        $image_paths = [];
        $check_sql = "SELECT name FROM product WHERE name = '$name' AND id != '$eid'";
        $check_result = mysqli_query($this->conn, $check_sql);
        if (mysqli_num_rows($check_result) > 0) {
            $this->sendResponse(400, "Product name already exists!");
        }

        if ($c_id == "default_value" || empty($c_id)) {
            $this->sendResponse(400, "Please select a valid category!");
        }

        $image_names = $_FILES['image_name']['name'];

        if (!empty($image_names[0])) {
            $max_image_size = 2 * 1024 * 1024;
            $image_sizes = $_FILES['image_name']['size'];
            foreach ($image_sizes as $image_size){
                if($image_size < $max_image_size){
                    $image_names = $_FILES["image_name"]["name"];
                    foreach ($image_names as $image_name) {
                        $image_ext = pathinfo($image_name, PATHINFO_EXTENSION);
                        if($image_ext != "jpg" && $image_ext != "png" && $image_ext != "jpeg" && $image_ext != "gif" ) {
                            $invalid_format4 = "Invalid format of image! insert only jpg or png or jpeg format";
                            $this->sendResponse(400,  $invalid_format4, 3);
                        }
                    }
                }else{
                    $invalid_size = "Image size must be less than 2mb";
                    $this->sendResponse(400, $invalid_size, 3);
                }
            }
            foreach ($image_names as $key => $image_name) {
                $ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $image_tmp = $_FILES['image_name']['tmp_name'][$key];
                    $new_image_name = 'img_' . date('mdYHis') . rand(100, 999) . '.' . $ext;
                    $upload_path = "../../View/asset/upload/" . $new_image_name;

                    if (move_uploaded_file($image_tmp, $upload_path)) {
                        $image_paths[] = $new_image_name;
                    } else {
                        $this->sendResponse(500, "Failed to upload image: $image_name");
                    }
                } else {
                    $this->sendResponse(400, "Invalid image format! Only JPG, JPEG, PNG allowed.",3);
                    break;
                }
            }

            $old_image_query = "SELECT image FROM product WHERE id = '$eid'";
            $old_image_result = mysqli_query($this->conn, $old_image_query);
            $old_image_row = mysqli_fetch_assoc($old_image_result);
            if ($old_image_row) {
                $old_images = explode(',', $old_image_row['image']);
                foreach ($old_images as $old_img) {
                    $old_img_path = "../../View/asset/upload/" . $old_img;
                    if (file_exists($old_img_path)) {
                        unlink($old_img_path);
                    }
                }
            }
            $new_image_str = implode(',', $image_paths);
            $update_sql = "UPDATE product SET name = '$name', c_id = '$c_id', image = '$new_image_str' WHERE id = '$eid'";
        } else {
            $update_sql = "UPDATE product SET name = '$name', c_id = '$c_id' WHERE id = '$eid'";
        }
        $update_result = mysqli_query($this->conn, $update_sql);
        if ($update_result) {
            $this->sendResponse(200, "Product updated successfully!");
        } else {
            $this->sendResponse(500, "Something went wrong while updating the product!");
        }
    }
}

$crud = new crud($conn);

if(isset($_POST['p_name']) && isset($_POST['c_name']) && !isset($_POST['eid'])){
    $crud->insert($_POST['p_name'],$_POST['c_name']);
} else if(isset($_POST['deleteid'])){
    $crud->delete($_POST['deleteid']);
} else if(isset($_POST['updateid'])){
    $crud->update($_POST['updateid']);
} else if(isset($_POST['eid'])){
    $crud->updatedata($_POST['eid']);
} else if (isset($_POST['action']) && $_POST['action'] == 'get_categories') {
    $crud->categoryShow();
} else if (isset($_POST['action']) && $_POST['action'] == 'get_products') {
    $crud->display();
}

?>
