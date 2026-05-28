<?php
session_start();

include '../config/database.php';

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM apg_assets WHERE id='$id'"
);

$apg = mysqli_fetch_assoc($query);

$message = "";

if (isset($_POST['update'])) {

    $apg_code = htmlspecialchars($_POST['apg_code']);

    $station_name = htmlspecialchars($_POST['station_name']);

    $model = htmlspecialchars($_POST['model']);

    $status = $_POST['status'];

    $last_maintenance = $_POST['last_maintenance'];

    $update = "UPDATE apg_assets SET

    apg_code='$apg_code',
    station_name='$station_name',
    model='$model',
    status='$status',
    last_maintenance='$last_maintenance'

    WHERE id='$id'";

    if (mysqli_query($conn, $update)) {

        $message = "APG Updated Successfully!";

        header("Refresh:1; url=apg.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit APG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Edit APG
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>APG Code</label>

                    <input type="text"
                        name="apg_code"
                        class="form-control"
                        value="<?php echo $apg['apg_code']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Station Name</label>

                    <input type="text"
                        name="station_name"
                        class="form-control"
                        value="<?php echo $apg['station_name']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Model</label>

                    <input type="text"
                        name="model"
                        class="form-control"
                        value="<?php echo $apg['model']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Status</label>

                    <select name="status"
                        class="form-control">

                        <option value="Operational">
                            Operational
                        </option>

                        <option value="Maintenance">
                            Maintenance
                        </option>

                        <option value="Faulty">
                            Faulty
                        </option>

                    </select>

                </div>

                <div class="form-group">

                    <label>Last Maintenance</label>

                    <input type="date"
                        name="last_maintenance"
                        class="form-control"
                        value="<?php echo $apg['last_maintenance']; ?>"
                        required>

                </div>

                <button type="submit"
                    name="update"
                    class="btn-login">

                    Update APG

                </button>

            </form>

            <br>

            <a href="apg.php"
                class="btn btn-info w-100">

                Back

            </a>

        </div>

    </div>

</body>

</html>