<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';

/* DELETE */

if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    mysqli_query(
        $conn,
        "DELETE FROM maintenance_records WHERE id='$id'"
    );
}

/* QUERY */

$query = "

SELECT

maintenance_records.*,
maintenance_jobs.id AS job_number,
apg_assets.apg_code

FROM maintenance_records

JOIN maintenance_jobs
ON maintenance_records.job_id = maintenance_jobs.id

JOIN apg_assets
ON maintenance_jobs.apg_id = apg_assets.id

ORDER BY maintenance_records.id DESC

";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Maintenance Records</title>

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
                        <a href="../maintenance-jobs/jobs.php">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            Maintenance Jobs
                        </a>
                    </li>

                    <li>
                        <a href="records.php">
                            <i class="fa-solid fa-file-lines"></i>
                            Maintenance Records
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

                    <h1>Maintenance Records</h1>

                    <p>
                        Completed maintenance history
                    </p>

                </div>

                <a href="create-record.php"
                    class="btn btn-info">

                    + Add Record

                </a>

            </div>

            <!-- TABLE -->

            <div class="dashboard-card">

                <div class="table-responsive">

                    <table class="table table-dark table-hover">

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>Job ID</th>
                                <th>APG</th>
                                <th>Work Done</th>
                                <th>Parts Used</th>
                                <th>Duration</th>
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
                                        #<?php echo $row['job_number']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['apg_code']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['work_done']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['parts_used']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['duration']; ?>
                                    </td>

                                    <td>

                                        <a href="edit-record.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-warning btn-sm">

                                            Edit

                                        </a>

                                        <a href="?delete=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this record?')">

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