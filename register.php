<?php
include '../config/database.php';

$message = "";

if (isset($_POST['register'])) {

    $full_name =
        htmlspecialchars($_POST['full_name']);

    $email =
        htmlspecialchars($_POST['email']);

    $password =
        htmlspecialchars($_POST['password']);

    $role =
        $_POST['role'];

    $status = "Active";

    $check = mysqli_query(
        $conn,

        "SELECT * FROM users
    WHERE email='$email'"
    );

    if (mysqli_num_rows($check) > 0) {

        $message =
            "Email Already Exists!";
    } else {

        $query = "INSERT INTO users

        (full_name, email,
        password, role, status)

        VALUES

        ('$full_name',
        '$email',
        '$password',
        '$role',
        '$status')";

        if (mysqli_query($conn, $query)) {

            $message =
                "Registration Successful!";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Register</title>

    <meta name="viewport"
        content="width=device-width,
initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body class="video-body">

    <!-- VIDEO -->

    <video autoplay muted loop playsinline
        class="bg-video">

        <source
            src="../assets/videos/bg-video.mp4"
            type="video/mp4">

    </video>

    <!-- REGISTER -->

    <div class="login-container">

        <div class="login-card">

            <h1 class="text-center mb-4">
                Register Account
            </h1>

            <p class="text-center text-warning">

                <?php echo $message; ?>

            </p>

            <form method="POST">

                <div class="mb-3">

                    <label>Full Name</label>

                    <input type="text"
                        name="full_name"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Email</label>

                    <input type="email"
                        name="email"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Password</label>

                    <input type="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>Role</label>

                    <select name="role"
                        class="form-control">

                        <option value="Admin">
                            Admin
                        </option>

                        <option value="Engineer">
                            Engineer
                        </option>

                        <option value="Operator">
                            Operator
                        </option>

                    </select>

                </div>

                <button type="submit"
                    name="register"
                    class="btn-login">

                    Register

                </button>

            </form>

            <br>

            <a href="login.php"
                class="btn btn-info w-100">

                Back To Login

            </a>

        </div>

    </div>

</body>

</html>