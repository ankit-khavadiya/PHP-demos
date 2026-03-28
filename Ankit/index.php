<?php

if(isset($_POST['submit'])){
    $pattern_no = $_POST['pattern_no'];
    $loop_name = $_POST['loop_name'];
    $length = $_POST['length'];

//    echo $pattern_no;
//    echo $loop_name;
//    echo $length;
    switch ($pattern_no) {
        case 1:
            if($loop_name=="for") {
                echo "Pattern no :1 and Loop 'For'";
                for ($i = 0; $i < $length; $i++) {
                    for ($j = 0; $j < $i; $j++) {
                        echo "*";
                    }
                    echo "<br>";
                }
            }elseif ($loop_name=="while") {
                echo "Pattern no :1 and Loop 'While'";
                $i =0;
                while($i < $length){
                    $j=0;
                    while($j < $i){
                        echo "*";
                        $j++;
                    }
                    echo "<br>";
                    $i++;
                }
            }else{
                echo "Pattern no :1 and Loop 'Do while'"."<br>";
                $i = 1;
                do {
                    $j = 1;
                    do {
                        echo "*";
                        $j++;
                    } while ($j <= $i);

                    echo "<br>";
                    $i++;
                } while ($i < $length);
            }
            break;

        case 2:
            if($loop_name=="for") {
                echo "Pattern no :2 and Loop 'For'";
                for($i = 0; $i < $length; $i++){
                    for($j = $i; $j < $length; $j++){
                        echo "&nbsp;&nbsp;";
                    }
                    for($k = 0; $k < $i; $k++){
                        echo "*";
                    }
                    echo "<br>";
                }
            }elseif ($loop_name=="while") {
                echo "Pattern no :2 and Loop 'While'";

                $i =0;
                while($i < $length){
                    $k=$i;
                    while($k < $length){
                        echo "&nbsp;&nbsp;";
                        $k++;
                    }
                    $j=0;
                    while($j < $i){
                        echo "*";
                        $j++;
                    }
                    echo "<br>";
                    $i++;
                }
            }else{
                echo "Pattern no :2 and Loop 'Do while'" . "<br>";
                $i = 1;
                do {
                    $k = $i;
                    do{
                        echo "&nbsp;&nbsp;";
                        $k++;
                    }while($k < $length);
                    $j = 1;
                    do {
                        echo "*";
                        $j++;
                    } while ($j <= $i);

                    echo "<br>";
                    $i++;
                } while ($i < $length);
            }
            break;

        case 3:
            if($loop_name=="for") {
                echo "Pattern no :3 and Loop 'For'";

                for($i = 0; $i < $length; $i++){
                    if($i%2==1) {
                        for ($j = 0; $j < $i; $j++) {
                            echo "*";
                        }
                        echo "<br>";
                    }else{
                        for ($j = 0; $j < $i; $j++) {
                            echo "+";
                        }
                        echo "<br>";
                    }
                }
            }elseif ($loop_name=="while") {
                echo "Pattern no :3 and Loop 'While'";

                $i =0;
                while($i < $length){
                    $j=0;
                    if($i%2==1) {
                        while ($j < $i) {
                            echo "*";
                            $j++;
                        }
                    }else{
                        while ($j < $i) {
                            echo "+";
                            $j++;
                        }
                    }
                    echo "<br>";
                    $i++;
                }
            }else{
                echo "Pattern no :3 and Loop 'Do while'"."<br>";

                $i = 1;
                do {
                    if($i%2==1) {
                        $j = 1;
                        do {
                            echo "*";
                            $j++;
                        } while ($j <= $i);
                    }else{
                        $j = 1;
                        do {
                            echo "+";
                            $j++;
                        } while ($j <= $i);
                    }
                    echo "<br>";
                    $i++;

                } while ($i < $length);
            }
            break;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pattern task</title>

</head>
<body>
    <form method="post">
        <label>Pattern no</label>
        <select name="pattern_no">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
        </select>
        <br>
        <br>
        <label>Loops</label>
        <select name="loop_name">
            <option value="for">For</option>
            <option value="while">while</option>
            <option value="do-while">do while</option>
        </select>
        <br>
        <br>
        <label>Length</label>
        <input name="length">

        <button name="submit">Submit</button>
    </form>
</body>
</html>


