<?php
session_start();

include '../config/database.php';

$message = "";

if (isset($_POST['create'])) {

    $apg_code = htmlspecialchars($_POST['apg_code']);

    $station_name = htmlspecialchars($_POST['station_name']);

    $model = htmlspecialchars($_POST['model']);

    $status = $_POST['status'];

    $last_maintenance = $_POST['last_maintenance'];

    $query = "INSERT INTO apg_assets

    (apg_code,station_name,model,status,last_maintenance)

    VALUES

    ('$apg_code',
    '$station_name',
    '$model',
    '$status',
    '$last_maintenance')";

    if (mysqli_query($conn, $query)) {

        $message = "APG Added Successfully!";
    } else {

        $message = "Failed To Add APG!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Create APG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Add APG Asset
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
                        required>

                </div>

                <div class="form-group">

                    <label>Station Name</label>

                    <input type="text"
                        name="station_name"
                        class="form-control"
                        required>

                </div>

                <div class="form-group">

                    <label>Model</label>

                    <input type="text"
                        name="model"
                        class="form-control"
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
                        required>

                </div>

                <button type="submit"
                    name="create"
                    class="btn-login">

                    Add APG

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