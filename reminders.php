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
        "DELETE FROM reminders WHERE id='$id'"
    );
}

/* QUERY */

$query = "

SELECT

reminders.*,
apg_assets.apg_code

FROM reminders

JOIN apg_assets
ON reminders.apg_id = apg_assets.id

ORDER BY reminder_date ASC

";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Reminders</title>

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
                            Jobs
                        </a>
                    </li>

                    <li>
                        <a href="reminders.php">
                            <i class="fa-solid fa-bell"></i>
                            Reminders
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

                    <h1>Maintenance Reminders</h1>

                    <p>
                        Upcoming maintenance notifications
                    </p>

                </div>

                <a href="create-reminder.php"
                    class="btn btn-info">

                    + Add Reminder

                </a>

            </div>

            <!-- TABLE -->

            <div class="dashboard-card">

                <div class="table-responsive">

                    <table class="table table-dark table-hover">

                        <thead>

                            <tr>

                                <th>ID</th>
                                <th>APG</th>
                                <th>Reminder Title</th>
                                <th>Reminder Date</th>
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
                                        <?php echo $row['title']; ?>
                                    </td>

                                    <td>
                                        <?php echo $row['reminder_date']; ?>
                                    </td>

                                    <td>

                                        <?php

                                        $current = date("Y-m-d");

                                        if ($row['reminder_date'] < $current) {

                                            echo "<span class='badge bg-danger'>
Overdue
</span>";
                                        } else {

                                            echo "<span class='badge bg-success'>
Upcoming
</span>";
                                        }

                                        ?>

                                    </td>

                                    <td>

                                        <a href="edit-reminder.php?id=<?php echo $row['id']; ?>"
                                            class="btn btn-warning btn-sm">

                                            Edit

                                        </a>

                                        <a href="?delete=<?php echo $row['id']; ?>"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete reminder?')">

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