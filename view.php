<?php
include "db.php";

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM student
            WHERE Name LIKE '%$search%'
            OR Email LIKE '%$search%'
            OR Phone LIKE '%$search%'
            OR Course LIKE '%$search%'";    
}
else
{
    $sql = "SELECT * FROM student";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student List</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search Student">
    <input type="submit" value="Search">
</form>

<br>



<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Course</th>
    <th>Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result))
{
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['Name']; ?></td>
    <td><?php echo $row['Email']; ?></td>
    <td><?php echo $row['Phone']; ?></td>
    <td><?php echo $row['Course']; ?></td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>">
            <button>Edit</button>
        </a>

        <a href="delete.php?id=<?php echo $row['id']; ?>">
            <button>Delete</button>
        </a>
    </td>
</tr>

<?php
}
?>

</table>

</body>
</html>