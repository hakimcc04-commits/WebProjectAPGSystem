<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';

/* DELETE APG */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM apg_assets WHERE id='$id'"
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

$query = "SELECT * FROM apg_assets

WHERE

apg_code LIKE '%$search%'
OR station_name LIKE '%$search%'
OR status LIKE '%$search%'

ORDER BY id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>APG Assets</title>

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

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
                        <a href="../users/users.php">
                            <i class="fa-solid fa-users"></i>
                            Users
                        </a>
                    </li>

                    <li>
                        <a href="apg.php">
                            <i class="fa-solid fa-train"></i>
                            APG Assets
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

                    <h1>APG Asset Management</h1>

                    <p>
                        Manage railway APG assets
                    </p>

                </div>

                <a href="create-apg.php"
                    class="btn btn-info">

                    + Add APG

                </a>

            </div>

            <!-- SEARCH -->

            <form method="GET"
                class="mb-4">

                <div class="row">

                    <div class="col-md-4">

                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search APG">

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
                                <th>APG Code</th>
                                <th>Station</th>
                                <th>Model</th>
                                <th>Status</th>
                                <th>Last Maintenance</th>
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
                                        <?php echo $row['apg_code']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['station_name']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['model']; ?>
                                    </td>

                                    <td>

                                        <?php

                                        $status = $row['status'];

                                        if ($status == "Operational") {
                                            echo "<span class='badge bg-success'>Operational</span>";
                                        } elseif ($status == "Maintenance") {
                                            echo "<span class='badge bg-warning'>Maintenance</span>";
                                        } else {
                                            echo "<span class='badge bg-danger'>Faulty</span>";
                                        }

                                        ?>

                                    </td>

                                    <td>
                                        <?php echo $row['last_maintenance']; ?>
                                    </td>

                                    <td>

                                        <a href='edit-apg.php?id=<?php echo $row['id']; ?>'
                                            class='btn btn-warning btn-sm'>

                                            Edit

                                        </a>

                                        <a href='?delete=<?php echo $row['id']; ?>'
                                            class='btn btn-danger btn-sm'
                                            onclick="return confirm('Delete this APG?')">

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