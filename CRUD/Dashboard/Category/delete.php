<?php

    include '../../conn.php';
    $id= $_GET['deleteid'];

    $sql = "DELETE FROM category WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    header("location: add.php");