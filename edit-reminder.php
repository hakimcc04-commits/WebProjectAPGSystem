<?php
session_start();

include '../config/database.php';

$id = intval($_GET['id']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM reminders WHERE id='$id'"
);

$reminder = mysqli_fetch_assoc($query);

$message = "";

if (isset($_POST['update'])) {

    $title = htmlspecialchars($_POST['title']);

    $reminder_date = $_POST['reminder_date'];

    $update = "UPDATE reminders SET

    title='$title',
    reminder_date='$reminder_date'

    WHERE id='$id'";

    if (mysqli_query($conn, $update)) {

        $message = "Reminder Updated!";

        header("Refresh:1; url=reminders.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Reminder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet"
        href="../assets/css/style.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <h2 class="text-center mb-4">
                Edit Reminder
            </h2>

            <p class="text-center text-success">
                <?php echo $message; ?>
            </p>

            <form method="POST">

                <div class="form-group">

                    <label>Reminder Title</label>

                    <input type="text"
                        name="title"
                        class="form-control"
                        value="<?php echo $reminder['title']; ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Reminder Date</label>

                    <input type="date"
                        name="reminder_date"
                        class="form-control"
                        value="<?php echo $reminder['reminder_date']; ?>"
                        required>

                </div>

                <button type="submit"
                    name="update"
                    class="btn-login">

                    Update Reminder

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