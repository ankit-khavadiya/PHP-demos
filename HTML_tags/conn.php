<?php

    $conn = mysqli_connect("localhost", "root", "root", "tag_task");
    if(!$conn){
        die("Connection failed: ".mysqli_connect_error());
    }