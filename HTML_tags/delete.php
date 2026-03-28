<?php

    include 'conn.php';

    $id = $_GET['deleteid'];
    $sql = "select filupload from html_tag where id='$id'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    $unlink = "upload/".$row['filupload'];
    if(unlink($unlink)){
        $sql = "DELETE FROM html_tag WHERE id = '$id'";
        $result = mysqli_query($conn, $sql);
        header("location: index.php");
    }else{
        echo "image not found";
    }

