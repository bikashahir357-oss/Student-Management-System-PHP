<?php
session_start();

include "db.php";

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$sql = "SELECT * FROM users WHERE email='$email'";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>My Profile</h3>

        </div>

        <div class="card-body">

            <h5>Name : <?php echo $row['Name']; ?></h5>

            <h5>Email : <?php echo $row['email']; ?></h5>

            <a href="dashboard.php" class="btn btn-primary">
                Dashboard
            </a>

            <a href="edit_profile.php" class="btn btn-warning">
                 Edit Profile
            </a>
            
          <a href="change_password.php" class="btn btn-secondary">
               Change Password
          </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

</div>

</body>
</html>