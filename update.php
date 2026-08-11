<?php
include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course = $_POST['course'];

$sql = "UPDATE student
SET
Name='$name',
Email='$email',
Phone='$phone',
Course='$course'
WHERE id=$id";

if(mysqli_query($conn, $sql))
{
    header("Location:view.php");
    exit();
}
else
{
    echo "Update Failed";
}
?>