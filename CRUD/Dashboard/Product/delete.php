<?php

    include '../../conn.php';
    if(isset($_GET['deleteid'])){
        $id = $_GET['deleteid'];

        $sql = "select image from product where id = '$id'";
        $result = mysqli_query($conn, $sql);
        $rows = mysqli_fetch_all($result,true);
        foreach ($rows as $row){
            $image = $row['image'];
            $images = "upload/$image";
            if(file_exists($images)){
                unlink($images);
            }
        }
        $sql = "DELETE FROM product WHERE id='$id'";
        $result = mysqli_query($conn, $sql);
        header("location: add.php");
    }

