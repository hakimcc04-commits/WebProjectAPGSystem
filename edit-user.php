<?php
session_start();

include '../config/database.php';

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$id'"
);

$user = mysqli_fetch_assoc($query);

$message = "";

if (isset($_POST['update'])) {

    $full_name = htmlspecialchars($_POST['full_name']);

    $email = htmlspecialchars($_POST['email']);

    $role = $_POST['role'];

    $status = $_POST['status'];

    $update = "UPDATE users SET

    full_name='$full_name',
    email='$email',
    role='$role',
    status='$status'

    WHERE id='$id'";

    if (mysqli_query($conn, $update)) {

        $message = "User Updated Successfully!";

        header("Refresh:1; url=users.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Edit User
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
                        value="<?php echo $user['full_name']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Email</label>

                    <input type="email"
                        name="email"
                        class="form-control"
                        value="<?php echo $user['email']; ?>"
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

                <div class="form-group">

                    <label>Status</label>

                    <select name="status"
                        class="form-control">

                        <option value="Active">
                            Active
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                    </select>

                </div>

                <button type="submit"
                    name="update"
                    class="btn-login">

                    Update User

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