<?php

include '../conn.php';


header('Content-Type: application/json');
class Crud
{
    public $conn;

    function __construct($conn){
        $this->conn = $conn;
    }

//    for response
    function sendResponse($statusCode,$message,$data = [])
    {
        header("Content-Type: application/json");

        http_response_code($statusCode);
        $response = json_encode([
            'success' => ($statusCode == 200),
            'message' => $message,
            'data' => $data
        ]);
        echo $response;
        exit();
    }

//    insert data
    function insert($name)
    {
        if($name){
            $sql = "select * from category where name='$name'";
            $result = mysqli_query($this->conn,$sql);
            if(mysqli_num_rows($result)>0){
                $this->sendResponse(400,'Category already exists!');
            }else{
                $sql = "INSERT INTO category(name) VALUES ('$name')";
                $result = mysqli_query($this->conn, $sql);
                if($result){
                    $this->sendResponse(200,'Category added successfully!');
                }
            }
        }else{
            $this->sendResponse(400,'Please Enter Category Name!');
        }
    }

//    delete data
    function delete($id)
    {
        $sql = "DELETE FROM category WHERE id='$id'";
        $result = mysqli_query($this->conn, $sql);
        if($result){
           $this->sendResponse(200,'Category deleted successfully!');
        }else
        {
            $this->sendResponse(500,'Something went wrong!');
        }
    }

//    display list
    function display() {
        $sql = "SELECT * FROM category ORDER BY id ASC";
        $result = mysqli_query($this->conn, $sql);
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

//    store specific id data in modal input tag
    function update($id){
        $sql = "select * from category where id = '$id'";
        $result = mysqli_query($this->conn, $sql);
        $row = mysqli_fetch_assoc($result);
        if($row>0){
           $categories[] = $row;
           $this->sendResponse(200, 'Modal open successfully!', $categories);
        }else{
            $this->sendResponse(500, 'Something went wrong!');
        }
    }

//    Update data
    function updatedata($id,$name){
        $sql = "SELECT * FROM category WHERE id = '$id'";
        $result = mysqli_query($this->conn, $sql);
        if (mysqli_num_rows($result) == 0) {
            $this->sendResponse(400, "Failed to update category details!",1);
            return;
        }
        $sql = "select * from category where name='$name' AND id !='$id'";
        $result = mysqli_query($this->conn,$sql);
        if(mysqli_num_rows($result)>0){
            $this->sendResponse(400,'Category already exists!');
        }else {
            $sql = "update category set name='$name' where id='$id'";
            $result = mysqli_query($this->conn, $sql);
            if ($result) {
               $this->sendResponse(200, 'Category updated successfully!');
            }else{
                $this->sendResponse(500, 'Something went wrong!');
            }
        }
    }
}

$crud = new crud($conn);

if(isset($_POST['c_name'])){
    $crud->insert($_POST['c_name']);
}else if(isset($_POST['deleteid'])){
    $crud->delete($_POST['deleteid']);
}else if(isset($_POST['updateid'])){
    $crud->update($_POST['updateid']);
}else if(isset($_POST['eid'])){
    $crud->updatedata($_POST['eid'] , $_POST['ec_name']);
}
else{
    $crud->display();
}


?>

