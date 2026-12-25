<?php
include "connection.php";

$person_name = "";
$message = "";
$rows = array();

if (isset($_POST["trainee_id"])) {
    $trainee_id = $_POST["trainee_id"];

    $person_result = mysqli_query($conn, "SELECT * FROM Trainees WHERE TraineeID = '$trainee_id'");

    if (mysqli_num_rows($person_result) == 0) {
        $message = "Error: trainee ID $trainee_id does not exist.";
    } else {
        $person = mysqli_fetch_assoc($person_result);
        $person_name = $person["FirstName"] . " " . $person["LastName"];

        $list_result = mysqli_query($conn, "SELECT * FROM Registrations WHERE TraineeID = '$trainee_id' ORDER BY RegistrationDate");

        while ($row = mysqli_fetch_assoc($list_result)) {
            $item_id = $row["TrainingCourseID"];
            $item_result = mysqli_query($conn, "SELECT CourseName, StartDate FROM TrainingCourses WHERE TrainingCourseID = '$item_id'");
            $item = mysqli_fetch_assoc($item_result);
            $row["ItemName"] = $item["CourseName"];
            $row["StartDate"] = $item["StartDate"];
            $rows[] = $row;
        }

        if (count($rows) == 0) {
            $message = "No records found for this trainee.";
        }
    }
}
?>
<!-- Header, menu and footer are the same as training.html -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>[Business name] - Training</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">Logo</div>
        <h1>[Business name]</h1>
    </header>
    <nav>
        <a href="training.html">Home</a>
        <a href="training.html#list" class="active">Training</a>
        <a href="trainee_courses.php">My Training</a>
        <a href="contact.html">Contact</a>
    </nav>
    <main>
        <div class="row">
            <div class="w68">
                <section>
                    <h2>Training for: <?php echo $person_name; ?></h2>
                    <p class="message-error"><?php echo $message; ?></p>
                    <table>
                        <tr>
                            <th>ID</th>
                            <th>Training Course</th>
                            <th>CourseName</th>
                            <th>Registered</th>
                            <th>Starts</th>
                        </tr>
                        <?php foreach ($rows as $row) { ?>
                            <tr>
                                <td><?php echo $row["RegistrationID"]; ?></td>
                                <td><?php echo $row["TrainingCourseID"]; ?></td>
                                <td><?php echo $row["ItemName"]; ?></td>
                                <td><?php echo $row["RegistrationDate"]; ?></td>
                                <td><?php echo $row["StartDate"]; ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                </section>
            </div>
            <div class="w32">
                <section>
                    <h2>Trainee ID</h2>
                    <form action="trainee_courses.php" method="POST">
                        <label for="trainee_id">Trainee ID</label>
                        <input type="number" id="trainee_id" name="trainee_id" min="1" required>
                        <button type="submit">Show</button>
                    </form>
                </section>
            </div>
        </div>
    </main>
    <footer>
        <div>Contact: [phone] | [email]</div>
        <div>
            <a href="https://www.facebook.com">Facebook</a>
            <a href="https://www.instagram.com">Instagram</a>
        </div>
    </footer>
</body>
</html>
