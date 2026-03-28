<?php

    $conn = mysqli_connect("localhost", "root", "root", "task_mysql");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }