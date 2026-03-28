<?php
    include "conn.php";

    $sql = "SELECT * FROM category";
    $result = mysqli_query($conn, $sql);
    echo "<button><a href='index.php'>Add category</a></button>"."<br><br>";
    echo "<table border='1'>";
    echo "<th>";
    echo "Category Id";
    echo "</th>";
    echo "<th>";
    echo "Category Name";
    echo "</th>";
    echo "<th>";
    echo "Operation";
    echo "</th>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['name'] . "</td>";
        echo "<td><button name='update'><a href='update.php?updateid=" . $row['id'] . "'>Update</a></button></td>";
        echo "<td><button name='delete'><a href='delete.php?deleteid=" . $row['id'] . "'>Delete</a></button></td>";
        echo "</tr>";
    }


