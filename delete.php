<?php

include "db.php";

$id = $_GET['id'];
$sql = "SELECT * FROM student";
if(mysqli_query($conn, $sql))
{
    header("Location:view.php");
    exit();
}
else
{
    echo "Delete Failed";
}

?>