<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Form se data nahi aaya!");
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$course = $_POST['course'] ?? '';

$sql = "INSERT INTO student (Name, Email, Phone, Course)
        VALUES ('$name', '$email', '$phone', '$course')";

if (mysqli_query($conn, $sql)) {

    echo "<h3 style='color:green;'>Student Saved Successfully!</h3>";

    echo "<br>";

    echo "<a href='insert.php'>Add Another Student</a>";

    echo "<br><br>";

    echo "<a href='show.php'>View Students</a>";

} else {

    echo "<h3 style='color:red;'>Database Error:</h3>";
    echo mysqli_error($conn);
}

?>