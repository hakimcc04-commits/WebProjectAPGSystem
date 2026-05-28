<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';

/* DELETE USER */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM users WHERE id='$id'"
    );
}

/* SEARCH */

$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string(
        $conn,
        $_GET['search']
    );
}

$query = "SELECT * FROM users
          WHERE full_name LIKE '%$search%'
          OR role LIKE '%$search%'
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Users Management</title>

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <!-- BOOTSTRAP -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- FONT AWESOME -->

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- CSS -->

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="main-container">

        <!-- SIDEBAR -->

        <div class="sidebar">

            <div>

                <h2 class="logo">
                    APG SYSTEM
                </h2>

                <ul class="menu">

                    <li>
                        <a href="../dashboard/dashboard.php">
                            <i class="fa-solid fa-chart-line"></i>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="users.php">
                            <i class="fa-solid fa-users"></i>
                            Users
                        </a>
                    </li>

                </ul>

            </div>

            <a href="../auth/logout.php"
                class="logout-btn">
                Logout
            </a>

        </div>

        <!-- CONTENT -->

        <div class="content">

            <div class="topbar">

                <div>
                    <h1>User Management</h1>
                    <p>Manage system users and roles</p>
                </div>

                <a href="create-user.php"
                    class="btn btn-info">
                    + Create User
                </a>

            </div>

            <!-- SEARCH -->

            <form method="GET" class="mb-4">

                <div class="row">

                    <div class="col-md-4">

                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search Name or Role">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-info w-100">
                            Search
                        </button>

                    </div>

                </div>

            </form>

            <!-- TABLE -->

            <div class="dashboard-card">

                <div class="table-responsive">

                    <table class="table table-dark table-hover">

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                                <tr>

                                    <td>
                                        <?php echo $row['id']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['full_name']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['email']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['role']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['status']; ?>
                                    </td>

                                    <td>

                                        <a href="edit-user.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="?delete=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this user?')">
                                            Delete
                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</body>

</html>