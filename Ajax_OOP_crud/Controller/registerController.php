<?php

    include 'conn.php';
    if(isset($_POST['register'])){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "select * from user where email='$email'";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) > 0){
            echo "email already exist";
        }else{
            $sql = "INSERT INTO user (name, email, password) VALUES ('$username', '$email', '$password')";
            $result = mysqli_query($conn, $sql);
            if($result){
                header('location: index.php');
            }
        }
    }