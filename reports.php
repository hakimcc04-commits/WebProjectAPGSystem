<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

include '../config/database.php';

/* TOTAL USERS */

$total_users =
    mysqli_num_rows(mysqli_query(
        $conn,
        "SELECT * FROM users"
    ));

/* TOTAL APG */

$total_apg =
    mysqli_num_rows(mysqli_query(
        $conn,
        "SELECT * FROM apg_assets"
    ));

/* TOTAL JOBS */

$total_jobs =
    mysqli_num_rows(mysqli_query(
        $conn,
        "SELECT * FROM maintenance_jobs"
    ));

/* COMPLETED */

$completed =
    mysqli_num_rows(mysqli_query(
        $conn,
        "SELECT * FROM maintenance_jobs
WHERE status='Completed'"
    ));

/* OVERDUE */

$overdue =
    mysqli_num_rows(mysqli_query(
        $conn,
        "SELECT * FROM maintenance_jobs
WHERE status='Overdue'"
    ));

/* IN PROGRESS */

$progress =
    mysqli_num_rows(mysqli_query(
        $conn,
        "SELECT * FROM maintenance_jobs
WHERE status='In Progress'"
    ));

?>

<!DOCTYPE html>
<html>

<head>

    <title>Reports & Analytics</title>

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet"
        href="../assets/css/style.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                        <a href="reports.php">
                            <i class="fa-solid fa-chart-pie"></i>
                            Reports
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

                    <h1>Reports & Analytics</h1>

                    <p>
                        Railway APG system statistics
                    </p>

                </div>

                <button onclick="window.print()"
                    class="btn btn-info">

                    Print Report

                </button>

            </div>

            <!-- STAT CARDS -->

            <div class="row g-4">

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <h5>Total Users</h5>

                        <h1>
                            <?php echo $total_users; ?>
                        </h1>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <h5>Total APG Assets</h5>

                        <h1>
                            <?php echo $total_apg; ?>
                        </h1>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <h5>Total Jobs</h5>

                        <h1>
                            <?php echo $total_jobs; ?>
                        </h1>

                    </div>

                </div>

                <div class="col-md-3">

                    <div class="dashboard-card">

                        <h5>Completed Jobs</h5>

                        <h1>
                            <?php echo $completed; ?>
                        </h1>

                    </div>

                </div>

            </div>

            <!-- CHARTS -->

            <div class="row mt-5">

                <div class="col-md-6">

                    <div class="dashboard-card">

                        <h4 class="mb-4">
                            Maintenance Status Chart
                        </h4>

                        <canvas id="statusChart"></canvas>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="dashboard-card">

                        <h4 class="mb-4">
                            System Summary Chart
                        </h4>

                        <canvas id="summaryChart"></canvas>

                    </div>

                </div>

            </div>

            <!-- SUMMARY SECTION -->

            <div class="dashboard-card mt-5">

                <h3>System Analytics Summary</h3>

                <br>

                <ul>

                    <li>
                        Total Registered Users:
                        <b><?php echo $total_users; ?></b>
                    </li>

                    <li>
                        Total APG Assets:
                        <b><?php echo $total_apg; ?></b>
                    </li>

                    <li>
                        Total Maintenance Jobs:
                        <b><?php echo $total_jobs; ?></b>
                    </li>

                    <li>
                        Completed Jobs:
                        <b><?php echo $completed; ?></b>
                    </li>

                    <li>
                        Jobs In Progress:
                        <b><?php echo $progress; ?></b>
                    </li>

                    <li>
                        Overdue Jobs:
                        <b><?php echo $overdue; ?></b>
                    </li>

                </ul>

            </div>

        </div>

    </div>

    <!-- CHART JS -->

    <script>
        /* STATUS CHART */

        const ctx1 =
            document.getElementById('statusChart');

        new Chart(ctx1, {

            type: 'bar',

            data: {

                labels: [
                    'Completed',
                    'In Progress',
                    'Overdue'
                ],

                datasets: [{

                    label: 'Maintenance Jobs',

                    data: [
                        <?php echo $completed; ?>,
                        <?php echo $progress; ?>,
                        <?php echo $overdue; ?>
                    ],

                    borderWidth: 1

                }]

            }

        });

        /* SUMMARY CHART */

        const ctx2 =
            document.getElementById('summaryChart');

        new Chart(ctx2, {

            type: 'pie',

            data: {

                labels: [
                    'Users',
                    'APG Assets',
                    'Jobs'
                ],

                datasets: [{

                    data: [
                        <?php echo $total_users; ?>,
                        <?php echo $total_apg; ?>,
                        <?php echo $total_jobs; ?>
                    ],

                    borderWidth: 1

                }]

            }

        });
    </script>

</body>

</html>