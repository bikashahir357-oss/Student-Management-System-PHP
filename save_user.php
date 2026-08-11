<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Password ko secure hash karo
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (Name, email, password)
            VALUES ('$name', '$email', '$hash')";

    if (mysqli_query($conn, $sql)) {

        echo "<h3 style='color:green;'>Registration Successful!</h3>";

        echo "<br>";

        echo "<a href='login.php'>Login Now</a>";

    } else {

        echo "Database Error: " . mysqli_error($conn);
    }

} else {

    echo "Invalid Request";
}

?>