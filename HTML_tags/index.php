<?php

    include "conn.php";

//    $sql = "use tag_task";
//    $result = mysqli_query($conn, $sql);

//    $sql = "create table html_tag (id int auto_increment not null primary key,
//                                   username varchar(50),
//                                   password varchar(50),
//                                   email varchar(50),
//                                   phone int(10),
//                                   gender varchar(50) default 'male',
//                                   interests varchar(50),
//                                   country varchar(50),
//                                   message TEXT,
//                                   filupload varchar(50),
//                                   birthday date,
//                                   volume int(100))";
//    $result = mysqli_query($conn,$sql);
//    if($result){
//        echo "table html_tag has been created";
//    }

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
        if($image_name) {
            if($image_size < $max_image_size){
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                if($ext != "jpg" && $ext != "png" && $ext != "gif" && $ext != "jpeg"){
                    $issError = true;
                    $image_error = "Sorry, only JPG, PNG & GIF files are allowed.";
                }
            }else{
                $issError = true;
                $invalid_size = "Image size must be less than 2mb";
            }
        } else{
            $issError = true;
            $image_select_error = "Please select a file to upload";
        }
        if(isset($birthday) && empty($birthday)){
            $issError = true;
            $birthday_emp = "Select your birthday";
        }
        if(isset($volume) && empty($volume)){
            $issError = true;
            $volume_emp = "Select your volume";
        }


        if(!$issError){
            if($_FILES["fileUpload"]){
                $image_name = $_FILES["fileUpload"]["name"];
                $image_tmp = $_FILES["fileUpload"]["tmp_name"];
                $ext = pathinfo($image_name, PATHINFO_EXTENSION);
                if(!is_dir('upload')){
                    mkdir('upload');
                }
                $image_name = 'img_'.date('mdYHis',time()).'.'.$ext;
                $image_path = "upload/".$image_name;
                if($ext == "jpg" || $ext == "png" || $ext == "jpeg"){
                    move_uploaded_file($image_tmp, $image_path);
                }

            }
            if($interest_arr) {
                $interest = implode(',',$interest_arr);
                echo $interest;
                $sql = "insert into html_tag(username,password,email,phone,gender,interests,country,message,filupload,birthday,volume) values ('$username','$password','$email','$phone','$gender','$interest','$country','$message','$image_name','$birthday','$volume')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    header("Location:index.php");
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
    <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php if(isset($username)){echo $username;}?>" required><br><br>
    <p style="color: red;"><?php if(isset($username_emp)){ echo $username_emp; } ?></p>

    <!-- Password Input -->
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" placeholder="Enter your password" value="<?php if(isset($password)){echo $password;}?>" required><br><br>
    <p style="color: red;"><?php if(isset($password_emp)){ echo $password_emp; } ?></p>


    <!-- Email Input -->
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" placeholder="Enter your email" value="<?php if(isset($email)){echo $email;}?>" required><br><br>
    <p style="color: red;"><?php if(isset($email_emp)){ echo $email_emp; } ?></p>

    <!-- Phone Number Input -->
    <label for="phone">Phone Number:</label>
    <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?php if(isset($phone)){echo $phone;}?>"><br><br>
    <p style="color: red;"><?php if(isset($phone_emp)){ echo $phone_emp; } ?></p>

    <!-- Radio Buttons -->
    <label>Gender:</label><br>
    <input type="radio" id="male" name="gender" value="male" <?php  if(isset($gender)){ echo strstr($gender,'male') ? 'checked' : ''; } ?> >
    <label for="male">Male</label><br>
    <input type="radio" id="female" name="gender" value="female" <?php  if(isset($gender)){ echo strstr($gender,'female') ? 'checked' : ''; } ?> >
    <label for="female">Female</label><br><br>
    <p style="color: red;"><?php if(isset($gender_emp)){ echo $gender_emp; } ?></p>

    <!-- Checkboxes -->
    <label>Interests:</label><br>
    <input type="checkbox" id="sports" name="interests[]" value="sports" <?php  if(isset($interests)){ echo in_array('sports',$interests) ? 'checked' : '';} ?> >
    <label for="sports">Sports</label><br>
    <input type="checkbox" id="music" name="interests[]" value="music" <?php  if(isset($interests)){ echo in_array('music',$interests) ? 'checked' : '';} ?> >
    <label for="music">Music</label><br><br>
    <p style="color: red;"><?php if(isset($interest_error)){ echo $interest_error; } ?></p>

    <!-- Select Dropdown -->
    <label for="country">Country:</label>
    <select id="country" name="country">
        <option selected disabled>Selecte country:--</option>
        <option value="United States">United States</option>
        <option value="Canada">Canada</option>
        <option value="United Kingdom">United Kingdom</option>
    </select><br><br>
    <p style="color: red;"><?php if(isset($country_emp)){ echo $country_emp; } ?></p>

    <!-- Textarea -->
    <label for="message">Message:</label><br>
    <textarea id="message" name="message" rows="4" cols="50" placeholder="Enter your message"><?php if(isset($message)){echo $message;}?></textarea><br><br>
    <p style="color: red;"><?php if(isset($message_emp)){ echo $message_emp; } ?></p>

    <!-- File Upload -->
    <label for="fileUpload">Upload File:</label>
    <input type="file" id="fileUpload" name="fileUpload"><br><br>

    <p style="color: red;"><?php if(isset($image_select_error)){ echo $image_select_error; } ?></p>
    <p style="color: red;"><?php if(isset($image_error)){ echo $image_error; } ?></p>
    <p style="color: red;"><?php if(isset($invalid_size)){ echo $invalid_size; } ?></p>

    <!-- Hidden Input -->
    <input type="hidden" name="user_id" value="12345"><br><br>

    <!-- Date Input -->
    <label for="birthday">Birthday:</label>
    <input type="date" id="birthday" name="birthday" value="<?php if(isset($birthday)){echo $birthday;}?>"><br><br>
    <p style="color: red;"><?php if(isset($birthday_emp)){ echo $birthday_emp; } ?></p>

    <!-- Range Input -->
    <label for="volume">Volume:</label>
    <input type="range" id="volume" name="volume" min="0" max="100"><br><br>

    <!-- Submit Button -->
    <button name="submit">submit</button>

    <!-- Reset Button -->
    <input type="reset" value="Reset">

    <table border="1">
        <tr>
            <th>Username</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Interests</th>
            <th>Country</th>
            <th>Message</th>
            <th>Upload File</th>
            <th>Birthday</th>
            <th>Volume</th>
        </tr>
        <?php

            $sql = "select * from html_tag";
            $result = mysqli_query($conn, $sql);
            $rows = mysqli_fetch_all($result,true);
            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>".$row['username']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['phone']."</td>";
                echo "<td>".$row['gender']."</td>";
                echo "<td>".$row['interests']."</td>";
                echo "<td>".$row['country']."</td>";
                echo "<td>".$row['message']."</td>";
                echo "<td><image src='upload/".$row['filupload']."'width='100' height='100'></td>";
                echo "<td>".$row['birthday']."</td>";
                echo "<td>".$row['volume']."</td>";
                echo "<td><button style='background-color: blue'><a style='color: white' href='update.php?updateid=".$row['id']."'>Update</a></button></td>";
                echo "<td><button style='background-color: red'><a style='color: white' href='delete.php?deleteid=".$row['id']."'>Delete</a></button></td>";
                echo "</tr>";
            }

        ?>
    </table>
</form>
</body>
</html>

