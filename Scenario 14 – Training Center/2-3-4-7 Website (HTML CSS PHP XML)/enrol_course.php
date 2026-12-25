<?php
include "connection.php";

$message = "";
$message_class = "message-error";
$show_applet = false;

if (isset($_POST["trainee_id"])) {
    $trainee_id = $_POST["trainee_id"];
    $training_course_id = $_POST["training_course_id"];
    $today = date("Y-m-d");

    $person_result = mysqli_query($conn, "SELECT * FROM Trainees WHERE TraineeID = '$trainee_id'");
    $item_result = mysqli_query($conn, "SELECT * FROM TrainingCourses WHERE TrainingCourseID = '$training_course_id'");

    if ($trainee_id == "" || $training_course_id == "") {
        $message = "Error: please complete all fields.";
    } elseif (mysqli_num_rows($person_result) == 0) {
        $message = "Error: trainee ID $trainee_id does not exist.";
    } elseif (mysqli_num_rows($item_result) == 0) {
        $message = "Error: training course ID $training_course_id does not exist.";
    } else {
        $item = mysqli_fetch_assoc($item_result);
        $dup_result = mysqli_query($conn, "SELECT * FROM Registrations WHERE TraineeID = '$trainee_id' AND TrainingCourseID = '$training_course_id'");
        $count_result = mysqli_query($conn, "SELECT * FROM Registrations WHERE TrainingCourseID = '$training_course_id'");

        if (mysqli_num_rows($dup_result) > 0) {
            $message = "Error: this trainee is already registered.";
        } elseif (mysqli_num_rows($count_result) >= $item["Capacity"]) {
            $message = "Sorry, this training course is full.";
            $show_applet = true;
        } else {
            $insert_sql = "INSERT INTO Registrations (TraineeID, TrainingCourseID, RegistrationDate)
                           VALUES ('$trainee_id', '$training_course_id', '$today')";

            if (mysqli_query($conn, $insert_sql)) {
                $message = "Saved. Registration ID: " . mysqli_insert_id($conn);
                $message_class = "message-ok";
            } else {
                $message = "Error: could not save. " . mysqli_error($conn);
            }
        }
    }
} else {
    $message = "Error: please use the form on the Training page.";
}
?>
<!-- Page part: header, menu and footer are the same as training.html -->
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
        <section>
            <p class="<?php echo $message_class; ?>"><?php echo $message; ?></p>
            <p><a href="training.html">Back</a></p>
        </section>
        <?php if ($show_applet) { ?>
            <!-- Java Applet message (JDK 8 appletviewer only) -->
            <applet code="MessageApplet.class" archive="MessageApplet.jar" width="600" height="100"></applet>
        <?php } ?>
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
