<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center mt-5">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-success text-white text-center">

                    <h3>User Registration</h3>

                </div>

                <div class="card-body">

                    <form action="save_user.php" method="POST">

                        <div class="mb-3">

                            <label>Name</label>

                            <input
                            type="text"
                            name="name"
                            class="form-control"
                            required>

                        </div>

                        <div class="mb-3">

                            <label>Email</label>

                            <input
                            type="email"
                            name="email"
                            class="form-control"
                            required>

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                        </div>

                        <div class="d-grid">

                            <button class="btn btn-success">
                                Register
                            </button>

                        </div>

                    </form>

                    <hr>

                    <p class="text-center">

                        Already have an account?

                        <a href="login.php">
                            Login
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>