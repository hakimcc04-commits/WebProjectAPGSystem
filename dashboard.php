<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';

/* TOTAL USERS */
$user_query = mysqli_query($conn, "SELECT * FROM users");
$total_users = mysqli_num_rows($user_query);

/* TOTAL APG */
$apg_query = mysqli_query($conn, "SELECT * FROM apg_assets");
$total_apg = mysqli_num_rows($apg_query);

/* TOTAL JOBS */
$job_query = mysqli_query($conn, "SELECT * FROM maintenance_jobs");
$total_jobs = mysqli_num_rows($job_query);

/* OVERDUE JOBS */
$overdue_query = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_jobs WHERE status='Overdue'"
);
$total_overdue = mysqli_num_rows($overdue_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>APG Dashboard</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICONS -->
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
                        <a href="../users/users.php">
                            <i class="fa-solid fa-users"></i>
                            Users
                        </a>
                    </li>

                    <li>
                        <a href="../apg/apg.php">
                            <i class="fa-solid fa-train"></i>
                            APG Assets
                        </a>
                    </li>

                    <li>
                        <a href="../maintenance-jobs/jobs.php">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            Maintenance Jobs
                        </a>
                    </li>

                    <li>
                        <a href="../maintenance-records/records.php">
                            <i class="fa-solid fa-file-lines"></i>
                            Records
                        </a>
                    </li>

                    <li>
                        <a href="../reminders/reminders.php">
                            <i class="fa-solid fa-bell"></i>
                            Reminders
                        </a>
                    </li>

                    <li>
                        <a href="../reports/reports.php">
                            <i class="fa-solid fa-chart-pie"></i>
                            Reports
                        </a>
                    </li>

                </ul>
            </div>

            <a href="../auth/logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </a>

        </div>

        <!-- MAIN CONTENT -->

        <div class="content">

            <!-- TOP BAR -->

            <div class="topbar">

                <div>
                    <h1>Railway APG Dashboard</h1>
                    <p>
                        Welcome,
                        <?php echo $_SESSION['full_name']; ?>
                    </p>
                </div>

                <div class="role-badge">
                    <?php echo $_SESSION['role']; ?>
                </div>

            </div>

            <!-- CARDS -->

            <div class="row g-4 mt-2">

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <i class="fa-solid fa-users dashboard-icon"></i>

                        <h5>Total Users</h5>

                        <h2>
                            <?php echo $total_users; ?>
                        </h2>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <i class="fa-solid fa-train dashboard-icon"></i>

                        <h5>Total APG</h5>

                        <h2>
                            <?php echo $total_apg; ?>
                        </h2>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <i class="fa-solid fa-screwdriver-wrench dashboard-icon"></i>

                        <h5>Maintenance Jobs</h5>

                        <h2>
                            <?php echo $total_jobs; ?>
                        </h2>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <i class="fa-solid fa-triangle-exclamation dashboard-icon"></i>

                        <h5>Overdue Jobs</h5>

                        <h2>
                            <?php echo $total_overdue; ?>
                        </h2>

                    </div>

                </div>

            </div>

            <!-- ROLE BASED SECTION -->

            <div class="dashboard-card mt-5">

                <h3>Role Based Information</h3>

                <br>

                <?php if ($_SESSION['role'] == "Admin") { ?>

                    <h5>
                        Admin can manage users, APG assets,
                        maintenance jobs and reports.
                    </h5>

                <?php } ?>

                <?php if ($_SESSION['role'] == "Engineer") { ?>

                    <h5>
                        Engineer can manage assigned maintenance jobs
                        and maintenance records.
                    </h5>

                <?php } ?>

                <?php if ($_SESSION['role'] == "Operator") { ?>

                    <h5>
                        Operator can monitor APG status and reminders.
                    </h5>

                <?php } ?>

            </div>

        </div>

    </div>

</body>

</html>