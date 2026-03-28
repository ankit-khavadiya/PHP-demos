<?php

    include "conn.php";
    $id = $_GET['updateid'];
    $sql = "select *from html_tag where id='$id'";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);
    if($row==NULL){
        header("location:index.php");
    }
    $username1 = $row['username'];
    $password1 = $row['password'];
    $email1 = $row['email'];
    $phone1 = $row['phone'];
    $gender1 = $row['gender'];
    $interests1 = $row['interests'];
    $birthday1 = $row['birthday'];
    $volume1 = $row['volume'];
    $country1 = $row['country'];
    $message1 = $row['message'];
    $file1 = $row['filupload'];


    if(isset($_POST["submit"])){
        $username = $_POST["username"];
        $password = $_POST["password"];
        $email = $_POST["email"];
        $phone = $_POST["phone"];
        $gender = $_POST["gender"];
        $issError = false;
        $interest_arr = [];
        $interests = $_POST["interests"];
        $birthday = $_POST["birthday"];
        $volume = $_POST["volume"];
        $country = $_POST["country"];
        $message = $_POST["message"];

        if(isset($username) && empty($username)){
            $issError = true;
            $username_emp = "Enter your username";
        }

        if(isset($password) && empty($password)){
            $issError = true;
            $password_emp = "Enter your password";
        }

        if(isset($email) && empty($email)){
            $issError = true;
            $email_emp = "Enter your email";
        }
        if(isset($phone) && empty($phone)){
            $issError = true;
            $phone_emp = "Enter your phone";
        }
        if(isset($gender) && empty($gender)){
            $issError = true;
            $gender_emp = "Select your gender";
        }

        if($interests){
            foreach ($interests as $interest) {
                if($interest){
                    $interest_arr[] = $interest;
                }
            }
        }else{
            $issError = true;
            $interest_error  = "Please select an interest";
        }
        if(isset($country) && empty($country)){
            $issError = true;
            $country_emp = "Select your country";
        }
        if (isset($message) && empty($message)){
            $issError = true;
            $message_emp = "Enter your message";
        }

        $image_name = $_FILES["fileUpload"]["name"];
        $image_size = $_FILES["fileUpload"]["size"];
        $max_image_size = 2 * 1024 * 1024;
        if (!empty($_FILES["fileUpload"]["name"])) {
            if ($image_size < $max_image_size) {
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                if ($ext != "jpg" && $ext != "png" && $ext != "gif" && $ext != "jpeg") {
                    $issError = true;
                    $image_error = "Sorry, only JPG, PNG & GIF files are allowed.";
                }
            } else {
                $issError = true;
                $invalid_size = "Image size must be less than 2mb";
            }
        } else {
            // Use the old image
            $image_name = $file1;
        }

        if(isset($birthday) && empty($birthday)){
            $issError = true;
            $birthday_emp = "Select your birthday";
        }
        if(isset($volume) && empty($volume)){
            $issError = true;
            $volume_emp = "Select your volume";
        }


        if(!$issError) {
            if ($_FILES["fileUpload"]['name']) {
                $image_name = $_FILES["fileUpload"]["name"];
                $image_tmp = $_FILES["fileUpload"]["tmp_name"];
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                $image_name = 'img_' . date('mdYHis', time()) . '.' . $ext;
                $image_path = "upload/" . $image_name;

                if ($ext == "jpg" || $ext == "png" || $ext == "jpeg") {
                   if(move_uploaded_file($image_tmp, $image_path)){
                       $sql = "select filupload from html_tag where id='$id'";
                       $result = mysqli_query($conn,$sql);
                       $row = mysqli_fetch_assoc($result);
                       $unlink = "upload/".$row['filupload'];
                       unlink($unlink);
                    }else{
                       echo "iamge not upload";
                   }
                }
                if ($interest_arr) {
                    $interest = implode(',', $interest_arr);
                    echo $interest;
                    $sql = "update html_tag set username = '$username',password = '$password',email = '$email',phone = '$phone',gender = '$gender',interests = '$interest',country = '$country',message = '$message',filupload = '$image_name',birthday = '$birthday',volume = '$volume' where id = '$id'";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        header("Location:index.php");
                    }
                }
            }else{
                if ($interest_arr) {
                    $interest = implode(',', $interest_arr);
                    echo $interest;
                    $sql = "update html_tag set username = '$username',password = '$password',email = '$email',phone = '$phone',gender = '$gender',interests = '$interest',country = '$country',message = '$message',filupload = '$file1',birthday = '$birthday',volume = '$volume' where id = '$id'";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        header("Location:index.php");
                    }
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample HTML Form</title>
</head>
<body>
<form method="post" enctype="multipart/form-data">
    <!-- Text Input -->
    <label for="username">Username:</label>
    <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php if(isset($username1)){echo $username1;}?>" required><br><br>
    <p style="color: red;"><?php if(isset($username_emp)){ echo $username_emp; } ?></p>

    <!-- Password Input -->
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" value="<?php if(isset($password1)){echo $password1;}?>" required><br><br>
    <p style="color: red;"><?php if(isset($password_emp)){ echo $password_emp; } ?></p>


    <!-- Email Input -->
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php if(isset($email1)){echo $email1;}?>" required><br><br>
    <p style="color: red;"><?php if(isset($email_emp)){ echo $email_emp; } ?></p>

    <!-- Phone Number Input -->
    <label for="phone">Phone Number:</label>
    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?php if(isset($phone1)){echo $phone1;}?>"><br><br>
    <p style="color: red;"><?php if(isset($phone_emp)){ echo $phone_emp; } ?></p>

    <!-- Radio Buttons -->
    <label>Gender:</label><br>
    <input type="radio" id="male" name="gender" value="male" <?php echo ($gender1=='male') ? 'checked' : ''; ?> >
    <label for="male">Male</label><br>
    <input type="radio" id="female" name="gender" value="female" <?php echo ($gender1=='female') ? 'checked' : ''; ?> >
    <label for="female">Female</label><br><br>
    <p style="color: red;"><?php if(isset($gender_emp)){ echo $gender_emp; } ?></p>

    <!-- Checkboxes -->
    <label>Interests:</label><br>
    <input type="checkbox" id="sports" name="interests[]" value="sports" <?php echo (strstr($interests1,'sports')) ? 'checked' : ''; ?> >
    <label for="sports">Sports</label><br>
    <input type="checkbox" id="music" name="interests[]" value="music" <?php echo (strstr($interests1,'music')) ? 'checked' : ''; ?> >
    <label for="music">Music</label><br><br>
    <p style="color: red;"><?php if(isset($interest_error)){ echo $interest_error; } ?></p>

    <!-- Select Dropdown -->
    <label for="country">Country:</label>
    <select id="country" name="country">
        <option selected><?php if(isset($country1)){ echo $country1;} ?></option>
        <option value="United States">United States</option>
        <option value="canada">Canada</option>
        <option value="United Kingdom">United Kingdom</option>
    </select><br><br>
    <p style="color: red;"><?php if(isset($country_emp)){ echo $country_emp; } ?></p>

    <!-- Textarea -->
    <label for="message">Message:</label><br>
    <textarea id="message" name="message" rows="4" cols="50" placeholder="Enter your message" ><?php if(isset($message1)){echo $message1;}?></textarea><br><br>
    <p style="color: red;"><?php if(isset($message_emp)){ echo $message_emp; } ?></p>

    <!-- File Upload -->
    <label for="fileUpload">Upload File:</label>
    <input type="file" id="fileUpload" name="fileUpload"><br><br>
    <?php if (!empty($file1)){ ?>
        <img src="upload/<?php echo $file1; ?>" width="100" height="100">
    <?php } ?>

    <p><?php if(isset($image_name1)){echo $image_name1;}?></p>
    <p style="color: red;"><?php if(isset($image_error)){ echo $image_error; } ?></p>
    <p style="color: red;"><?php if(isset($invalid_size)){ echo $invalid_size; } ?></p>

    <!-- Hidden Input -->
    <input type="hidden" name="user_id" value="12345"><br><br>

    <!-- Date Input -->
    <label for="birthday">Birthday:</label>
    <input type="date" id="birthday" name="birthday" value="<?php if(isset($birthday1)){echo $birthday1;}?>"><br><br>
    <p style="color: red;"><?php if(isset($birthday_emp)){ echo $birthday_emp; } ?></p>

    <!-- Range Input -->
    <label for="volume">Volume:</label>
    <input type="range" id="volume" name="volume" min="0" max="100"><br><br>

    <!-- Submit Button -->
    <button name="submit">Update</button>

    <!-- Reset Button -->
    <input type="reset" value="Reset">

</form>
</body>
</html>

