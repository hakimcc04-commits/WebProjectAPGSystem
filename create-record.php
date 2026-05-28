<?php
session_start();

include '../config/database.php';

$message = "";

/* GET COMPLETED JOBS */

$job_query = mysqli_query(
    $conn,

    "SELECT maintenance_jobs.id,
apg_assets.apg_code

FROM maintenance_jobs

JOIN apg_assets
ON maintenance_jobs.apg_id = apg_assets.id

WHERE maintenance_jobs.status='Completed'"
);

if (isset($_POST['create'])) {

    $job_id = $_POST['job_id'];

    $work_done = htmlspecialchars($_POST['work_done']);

    $parts_used = htmlspecialchars($_POST['parts_used']);

    $duration = htmlspecialchars($_POST['duration']);

    $notes = htmlspecialchars($_POST['notes']);

    $query = "INSERT INTO maintenance_records

    (job_id, work_done, parts_used, duration, notes)

    VALUES

    ('$job_id',
    '$work_done',
    '$parts_used',
    '$duration',
    '$notes')";

    if (mysqli_query($conn, $query)) {

        $message = "Maintenance Record Added!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Create Record</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Add Maintenance Record
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>Select Completed Job</label>

                    <select name="job_id"
                        class="form-control">

                        <?php while ($job = mysqli_fetch_assoc($job_query)) { ?>

                            <option value="<?php echo $job['id']; ?>">

                                Job #<?php echo $job['id']; ?>
                                -
                                <?php echo $job['apg_code']; ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Work Done</label>

                    <textarea name="work_done"
                        class="form-control"
                        rows="3"></textarea>

                </div>

                <div class="form-group">

                    <label>Parts Used</label>

                    <input type="text"
                        name="parts_used"
                        class="form-control">

                </div>

                <div class="form-group">

                    <label>Duration</label>

                    <input type="text"
                        name="duration"
                        class="form-control"
                        placeholder="Example: 2 Hours">

                </div>

                <div class="form-group">

                    <label>Notes</label>

                    <textarea name="notes"
                        class="form-control"
                        rows="3"></textarea>

                </div>

                <button type="submit"
                    name="create"
                    class="btn-login">

                    Add Record

                </button>

            </form>

            <br>

            <a href="records.php"
                class="btn btn-info w-100">

                Back

            </a>

        </div>

    </div>

</body>

</html>