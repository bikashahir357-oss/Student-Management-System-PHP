<?php
session_start();
include "db.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];

$sql = "UPDATE users
        SET Name='$name', email='$email'
        WHERE id='$id'";

if (mysqli_query($conn, $sql)) {

    $_SESSION['email'] = $email;

    header("Location: profile.php");
    exit();

} else {

    echo "Update Failed: " . mysqli_error($conn);
}
?>