<?php

session_start();
include "db.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

// User information
$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Total students
$student_sql = "SELECT COUNT(*) AS total_students FROM student";
$student_result = mysqli_query($conn, $student_sql);
$student_data = mysqli_fetch_assoc($student_result);

// Total users
$user_sql = "SELECT COUNT(*) AS total_users FROM users";
$user_result = mysqli_query($conn, $user_sql);
$user_data = mysqli_fetch_assoc($user_result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<!-- Navbar -->

<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            Student Management System
        </a>

        <div>

            <a href="profile.php" class="btn btn-outline-light">
                Profile
            </a>

            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

</nav>


<!-- Dashboard -->

<div class="container mt-5">

    <h2>
        Welcome, <?php echo $user['Name']; ?> 👋
    </h2>

    <p class="text-muted">
        Welcome to your Student Management Dashboard.
    </p>


    <!-- Cards -->

    <div class="row mt-4">

        <!-- Students -->

        <div class="col-md-6 mb-3">

            <div class="card shadow">

                <div class="card-body">

                    <h5 class="card-title">
                        Total Students
                    </h5>

                    <h1>
                        <?php echo $student_data['total_students']; ?>
                    </h1>

                    <a href="student_list.php"
                       class="btn btn-primary">
                        View Students
                    </a>

                </div>

            </div>

        </div>


        <!-- Users -->

        <div class="col-md-6 mb-3">

            <div class="card shadow">

                <div class="card-body">

                    <h5 class="card-title">
                        Total Users
                    </h5>

                    <h1>
                        <?php echo $user_data['total_users']; ?>
                    </h1>

                    <a href="profile.php"
                       class="btn btn-success">
                        My Profile
                    </a>

                </div>

            </div>

        </div>

    </div>


    <!-- Quick Actions -->

    <div class="card shadow mt-3">

        <div class="card-body">

            <h4>Quick Actions</h4>

            <br>

            <a href="insert.php"
               class="btn btn-primary">
                + Add Student
            </a>

            <a href="student_list.php"
               class="btn btn-dark">
                View Students
            </a>

            <a href="profile.php"
               class="btn btn-warning">
                Profile
            </a>

        </div>

    </div>

</div>

</body>

</html>