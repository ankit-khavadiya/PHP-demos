<?php

    include 'conn.php';

    session_start();
    if(isset($_SESSION['email'])){
        header("location: ../View/Dashboard/dashboard.php");
    }
    $sql = "SELECT * FROM user";
    if (isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM user WHERE email = '$email' AND password = '$password'";

        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['email'] = $row['email'];
            $_SESSION['password'] = $row['password'];
            header('location: ../View/Dashboard/dashboard.php');
        }else{
            echo "<script>alert('Email or Password is Wrong');</script>";
        }
    }
?>