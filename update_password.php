<?php

session_start();
include "db.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];
$confirm_password = $_POST['confirm_password'];

// User find karo
$sql = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("User not found");
}

// Old password verify karo
if (!password_verify($old_password, $row['password'])) {
    die("Old Password is Incorrect!");
}

// New password check
if ($new_password !== $confirm_password) {
    die("New Password and Confirm Password do not match!");
}

// New password hash karo
$hash = password_hash($new_password, PASSWORD_DEFAULT);

// Database update
$sql = "UPDATE users
        SET password='$hash'
        WHERE email='$email'";

if (mysqli_query($conn, $sql)) {

    echo "Password Changed Successfully!<br><br>";

    echo "<a href='profile.php'>Go to Profile</a>";

} else {

    echo "Password Update Failed: " . mysqli_error($conn);
}

?>