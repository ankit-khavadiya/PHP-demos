<?php
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    include "conn.php";
    $id = $_GET['updateid'];
    $sql = "select * from category where id = '$id'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    if($row==null){
        header("Location: display.php");
    }
    $c_name = $row['name'];

    if(isset($_POST['submit'])) {
        $name = $_POST['c_name'];
        $sql = "select * from category where name = '$name' AND id != '$id'";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result) > 0 ) {
            echo "this category already exists";
        }else{
            $sql = "update category set name = '$name' where id = '$id'";
            $result = mysqli_query($conn, $sql);

            if ($result) {
                header("location: display.php");
            } else {
                echo mysqli_error($conn);
            }
        }
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category crud</title>
</head>
<body>
<form method="post">
    <label>Category Name</label>
    <input name="c_name" value="<?php echo $c_name?>" required>

    <button name="submit">Submit</button>
</form>
</body>
</html>
