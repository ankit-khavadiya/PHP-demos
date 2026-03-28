<?php
    include 'conn.php';
    session_start();
    if(isset($_SESSION['email'])){
        header("location: Dashboard/dashboard.php");
    }
//    $sql = "use task_mysql";
//    $result = mysqli_query($conn, $sql);
//    Create table
//    $sql = "create table user(id int auto_increment not null primary key,name varchar(50),email varchar(50) unique,password varchar(50))";
//    $result = mysqli_query($conn, $sql);
//    if ($result) {
//        echo "create table table";
//    }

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
            header('location: Dashboard/dashboard.php');
        }else{
            echo "<script>alert('Email or Password is Wrong');</script>";
        }

    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" >

</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    Login
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label" >Email address</label>
                            <input type="email" class="form-control" id="email" name = "email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name ="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary" name="login">Login</button>

                        <p>you have register ? <a href="register.php">Register now</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
