<?php

include '../../Controller/conn.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <?php include 'header.php';?>
        <div class="col-md-12">
            <h1 class = "mt-3">Admin Dashboard</h1>
            <div class="card">
                <div class="card-body">
                    <form>
                        <div class="container d-flex">
                            <div class="container">
                                <h3>Total Category</h3>
                                <p><?php

                                    $sql = "SELECT count(id) as c_count FROM category";
                                    $result = mysqli_query($conn, $sql);
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['c_count'];

                                    ?></p>
                            </div><div class="container">
                                <h3>Total product</h3>
                                <p><?php

                                    $sql = "SELECT count(id) as p_count FROM product";
                                    $result = mysqli_query($conn, $sql);
                                    $row = mysqli_fetch_assoc($result);
                                    echo $row['p_count'];

                                    ?></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>