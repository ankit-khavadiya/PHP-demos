<?php
    include "conn.php";

    if(isset($_GET['deleteid'])){
        $id = $_GET['deleteid'];

        $sql = "DELETE FROM category WHERE id=$id";
        $result = mysqli_query($conn,$sql);

        if($result){
            header("location:display.php");
        }else{
            echo mysqli_error($conn);
        }
    }
?>