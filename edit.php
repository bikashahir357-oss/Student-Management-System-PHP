<?php
include "db.php";

$id = $_GET['id'];
$sql = "SELECT * FROM student";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

Name:<br>
<input type="text" name="name" value="<?php echo $row['Name']; ?>"><br><br>

Email:<br>
<input type="email" name="email" value="<?php echo $row['Email']; ?>"><br><br>

Phone:<br>
<input type="text" name="phone" value="<?php echo $row['Phone']; ?>"><br><br>

Course:<br>
<input type="text" name="course" value="<?php echo $row['Course']; ?>"><br><br>

<input type="submit" value="Update">

</form>

</body>
</html>