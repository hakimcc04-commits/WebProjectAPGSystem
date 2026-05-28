<?php
session_start();

include '../config/database.php';

$message = "";

if (isset($_POST['create'])) {

    $full_name = htmlspecialchars($_POST['full_name']);

    $email = htmlspecialchars($_POST['email']);

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $role = $_POST['role'];

    $query = "INSERT INTO users
    (full_name,email,password,role)

    VALUES

    ('$full_name','$email','$password','$role')";

    if (mysqli_query($conn, $query)) {

        $message = "User Created Successfully!";
    } else {

        $message = "Failed To Create User!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Create User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Create User
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>Full Name</label>

                    <input type="text"
                        name="full_name"
                        class="form-control"
                        required>

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input type="email"
                        name="email"
                        class="form-control"
                        required>

                </div>

                <div class="form-group">

                    <label>Password</label>

                    <input type="password"
                        name="password"
                        class="form-control"
                        required>

                </div>

                <div class="form-group">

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
                    name="create"
                    class="btn-login">

                    Create User

                </button>

            </form>

            <br>

            <a href="users.php"
                class="btn btn-info w-100">

                Back

            </a>

        </div>

    </div>

</body>

</html>