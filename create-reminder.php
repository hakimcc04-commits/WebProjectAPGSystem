<?php
session_start();

include '../config/database.php';

$message = "";

$apg_query = mysqli_query(
    $conn,
    "SELECT * FROM apg_assets"
);

if (isset($_POST['create'])) {

    $apg_id = $_POST['apg_id'];

    $title = htmlspecialchars($_POST['title']);

    $reminder_date = $_POST['reminder_date'];

    $query = "INSERT INTO reminders

    (apg_id, title, reminder_date)

    VALUES

    ('$apg_id',
    '$title',
    '$reminder_date')";

    if (mysqli_query($conn, $query)) {

        $message = "Reminder Added!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Create Reminder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Add Reminder
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>Select APG</label>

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

                    <label>Reminder Title</label>

                    <input type="text"
                        name="title"
                        class="form-control"
                        required>

                </div>

                <div class="form-group">

                    <label>Reminder Date</label>

                    <input type="date"
                        name="reminder_date"
                        class="form-control"
                        required>

                </div>

                <button type="submit"
                    name="create"
                    class="btn-login">

                    Add Reminder

                </button>

            </form>

            <br>

            <a href="reminders.php"
                class="btn btn-info w-100">

                Back

            </a>

        </div>

    </div>

</body>

</html>