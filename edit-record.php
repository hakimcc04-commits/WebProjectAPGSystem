<?php
session_start();

include '../config/database.php';

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM maintenance_records WHERE id='$id'"
);

$record = mysqli_fetch_assoc($query);

$message = "";

if (isset($_POST['update'])) {

    $work_done = htmlspecialchars($_POST['work_done']);

    $parts_used = htmlspecialchars($_POST['parts_used']);

    $duration = htmlspecialchars($_POST['duration']);

    $notes = htmlspecialchars($_POST['notes']);

    $update = "UPDATE maintenance_records SET

    work_done='$work_done',
    parts_used='$parts_used',
    duration='$duration',
    notes='$notes'

    WHERE id='$id'";

    if (mysqli_query($conn, $update)) {

        $message = "Record Updated Successfully!";

        header("Refresh:1; url=records.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Record</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Edit Maintenance Record
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>Work Done</label>

                    <textarea name="work_done"
                        class="form-control"
                        rows="3"><?php echo $record['work_done']; ?></textarea>

                </div>

                <div class="form-group">

                    <label>Parts Used</label>

                    <input type="text"
                        name="parts_used"
                        class="form-control"
                        value="<?php echo $record['parts_used']; ?>">

                </div>

                <div class="form-group">

                    <label>Duration</label>

                    <input type="text"
                        name="duration"
                        class="form-control"
                        value="<?php echo $record['duration']; ?>">

                </div>

                <div class="form-group">

                    <label>Notes</label>

                    <textarea name="notes"
                        class="form-control"
                        rows="3"><?php echo $record['notes']; ?></textarea>

                </div>

                <button type="submit"
                    name="update"
                    class="btn-login">

                    Update Record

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