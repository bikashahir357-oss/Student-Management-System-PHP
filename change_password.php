<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <h3>Change Password</h3>
        </div>

        <div class="card-body">

            <form action="/php-learning/update_password.php" method="POST">
                <div class="mb-3">
                    <label>Old Password</label>

                    <input type="password"
                           name="old_password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>New Password</label>

                    <input type="password"
                           name="new_password"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>

                    <input type="password"
                           name="confirm_password"
                           class="form-control"
                           required>
                </div>

                <button type="submit" class="btn btn-danger">
                    Change Password
                </button>

                <a href="/php-learning/profile.php"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>