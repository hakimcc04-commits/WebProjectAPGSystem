<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';

/* DELETE JOB */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM maintenance_jobs WHERE id='$id'"
    );
}

/* FILTER */

$filter = "";

if (isset($_GET['status'])) {

    $filter = mysqli_real_escape_string(
        $conn,
        $_GET['status']
    );
}

$query = "

SELECT

maintenance_jobs.*,
apg_assets.apg_code,
users.full_name

FROM maintenance_jobs

JOIN apg_assets
ON maintenance_jobs.apg_id = apg_assets.id

JOIN users
ON maintenance_jobs.engineer_id = users.id

";

if ($filter != "") {

    $query .= " WHERE maintenance_jobs.status='$filter'";
}

$query .= " ORDER BY maintenance_jobs.id DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Maintenance Jobs</title>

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
                        <a href="../apg/apg.php">
                            <i class="fa-solid fa-train"></i>
                            APG Assets
                        </a>
                    </li>

                    <li>
                        <a href="jobs.php">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            Maintenance Jobs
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

                    <h1>Maintenance Jobs</h1>

                    <p>
                        Manage APG maintenance schedules
                    </p>

                </div>

                <a href="create-job.php"
                    class="btn btn-info">

                    + Create Job

                </a>

            </div>

            <!-- FILTER -->

            <form method="GET"
                class="mb-4">

                <div class="row">

                    <div class="col-md-4">

                        <select name="status"
                            class="form-control">

                            <option value="">
                                All Status
                            </option>

                            <option value="Planned">
                                Planned
                            </option>

                            <option value="In Progress">
                                In Progress
                            </option>

                            <option value="Completed">
                                Completed
                            </option>

                            <option value="Overdue">
                                Overdue
                            </option>

                        </select>

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-info w-100">
                            Filter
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
                                <th>APG</th>
                                <th>Engineer</th>
                                <th>Planned Date</th>
                                <th>Priority</th>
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
                                        <?php echo $row['apg_code']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['full_name']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['planned_date']; ?>
                                    </td>

                                    <td>

                                        <?php

                                        $priority = $row['priority'];

                                        if ($priority == "High") {
                                            echo "<span class='badge bg-danger'>High</span>";
                                        } elseif ($priority == "Medium") {
                                            echo "<span class='badge bg-warning'>Medium</span>";
                                        } else {
                                            echo "<span class='badge bg-success'>Low</span>";
                                        }

                                        ?>

                                    </td>

                                    <td>

                                        <?php

                                        $status = $row['status'];

                                        if ($status == "Completed") {
                                            echo "<span class='badge bg-success'>Completed</span>";
                                        } elseif ($status == "In Progress") {
                                            echo "<span class='badge bg-info'>In Progress</span>";
                                        } elseif ($status == "Overdue") {
                                            echo "<span class='badge bg-danger'>Overdue</span>";
                                        } else {
                                            echo "<span class='badge bg-warning'>Planned</span>";
                                        }

                                        ?>

                                    </td>

                                    <td>

                                        <a href="edit-job.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-warning btn-sm">

                                            Edit

                                        </a>

                                        <a href="?delete=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this job?')">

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