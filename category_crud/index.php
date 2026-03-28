<?php
    include "conn.php";
    if(isset($_POST['submit'])){
        $name = $_POST['c_name'];
        $sql = "select * from category where name='$name'";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result)>0){
            echo "this category already exists";
        }else{
            $sql = "INSERT INTO category (name) VALUES ('$name')";
            $result = mysqli_query($conn,$sql);
            if($result){
                header("location:display.php");
            }else{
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
        <input name="c_name" value="<?php echo $name; ?>" required>

        <button name="submit">Submit</button>
    </form>
</body>
</html>