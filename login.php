<?php
session_start();

include '../config/database.php';

$message = "";

if (isset($_POST['login'])) {

    $email =
        mysqli_real_escape_string(
            $conn,
            $_POST['email']
        );

    $password =
        mysqli_real_escape_string(
            $conn,
            $_POST['password']
        );

    $query = mysqli_query(
        $conn,

        "SELECT * FROM users
    WHERE email='$email'"
    );

    if (mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        if ($password == $user['password']) {

            $_SESSION['user_id'] =
                $user['id'];

            $_SESSION['role'] =
                $user['role'];

            $_SESSION['full_name'] =
                $user['full_name'];

            header("Location: ../dashboard/dashboard.php");
            exit();
        } else {

            $message =
                "Wrong Password!";
        }
    } else {

        $message =
            "User Not Found!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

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

    <!-- LOGIN -->

    <div class="login-container">

        <div class="login-card">

            <h1 class="text-center mb-4">
                APG SYSTEM
            </h1>

            <p class="text-center text-danger">

                <?php echo $message; ?>

            </p>

            <form method="POST">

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

                <button type="submit"
                    name="login"
                    class="btn-login">

                    Login

                </button>

            </form>

            <br>

            <a href="register.php"
                class="btn btn-info w-100">

                Register Account

            </a>

        </div>

    </div>

</body>

</html>