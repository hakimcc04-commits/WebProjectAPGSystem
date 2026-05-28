<?php
session_start();

include '../config/database.php';

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_jobs WHERE id='$id'"
);

$job = mysqli_fetch_assoc($query);

$message = "";

/* APG */

$apg_query = mysqli_query(
    $conn,
    "SELECT * FROM apg_assets"
);

/* ENGINEERS */

$engineer_query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE role='Engineer'"
);

if (isset($_POST['update'])) {

    $apg_id = $_POST['apg_id'];

    $engineer_id = $_POST['engineer_id'];

    $planned_date = $_POST['planned_date'];

    $description = htmlspecialchars($_POST['description']);

    $priority = $_POST['priority'];

    $status = $_POST['status'];

    $update = "UPDATE maintenance_jobs SET

    apg_id='$apg_id',
    engineer_id='$engineer_id',
    planned_date='$planned_date',
    description='$description',
    priority='$priority',
    status='$status'

    WHERE id='$id'";

    if (mysqli_query($conn, $update)) {

        $message = "Job Updated Successfully!";

        header("Refresh:1; url=jobs.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Job</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Edit Maintenance Job
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>APG</label>

                    <select name="apg_id"
                        class="form-control">

                        <?php while ($apg = mysqli_fetch_assoc($apg_query)) { ?>

                            <option value="<?php echo $apg['id']; ?>">

                                <?php echo $apg['apg_code']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Engineer</label>

                    <select name="engineer_id"
                        class="form-control">

                        <?php while ($eng = mysqli_fetch_assoc($engineer_query)) { ?>

                            <option value="<?php echo $eng['id']; ?>">

                                <?php echo $eng['full_name']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Planned Date</label>

                    <input type="date"
                        name="planned_date"
                        class="form-control"
                        value="<?php echo $job['planned_date']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Description</label>

                    <textarea name="description"
                        class="form-control"
                        rows="3"><?php echo $job['description']; ?></textarea>

                </div>

                <div class="form-group">

                    <label>Priority</label>

                    <select name="priority"
                        class="form-control">

                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Status</label>

                    <select name="status"
                        class="form-control">

                        <option value="Planned">Planned</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                        <option value="Overdue">Overdue</option>

                    </select>

                </div>

                <button type="submit"
                    name="update"
                    class="btn-login">

                    Update Job

                </button>

            </form>

            <br>

            <a href="jobs.php"
                class="btn btn-info w-100">

                Back

            </a>

        </div>

    </div>

</body>

</html>