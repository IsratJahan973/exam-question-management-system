<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}


/* Assign course */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id = $_POST["teacher_id"];
    $course_code = $_POST["course_code"];

    /* Check whether assignment already exists */

    $check = "SELECT * FROM teacher_course
              WHERE teacher_id='$teacher_id'
              AND course_code='$course_code'";

    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {

        $message = "This course is already assigned to this teacher!";

    } else {

        $sql = "INSERT INTO teacher_course
                (teacher_id, course_code)
                VALUES
                ('$teacher_id', '$course_code')";

        if (mysqli_query($conn, $sql)) {

            $message = "Course assigned successfully!";

        } else {

            $message = "Error: " . mysqli_error($conn);
        }
    }
}


/* Get teachers */

$teacher_sql = "SELECT teacher_id, teacher_name
                FROM teacher";

$teacher_result = mysqli_query($conn, $teacher_sql);


/* Get courses */

$course_sql = "SELECT course_code, course_name
               FROM course";

$course_result = mysqli_query($conn, $course_sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Assign Course</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Assign Course to Teacher</h2>


    <?php

    if (isset($message)) {

        echo "<p class='message'>$message</p>";

    }

    ?>


    <form method="POST">


        <div class="form-row">

            <label>Select Teacher</label>

            <select name="teacher_id" required>

                <option value="">
                    -- Select Teacher --
                </option>

                <?php

                while ($teacher = mysqli_fetch_assoc($teacher_result)) {

                    echo "<option value='".$teacher["teacher_id"]."'>";

                    echo $teacher["teacher_id"]
                         . " - "
                         . $teacher["teacher_name"];

                    echo "</option>";
                }

                ?>

            </select>

        </div>


        <div class="form-row">

            <label>Select Course</label>

            <select name="course_code" required>

                <option value="">
                    -- Select Course --
                </option>

                <?php

                while ($course = mysqli_fetch_assoc($course_result)) {

                    echo "<option value='".$course["course_code"]."'>";

                    echo $course["course_code"]
                         . " - "
                         . $course["course_name"];

                    echo "</option>";
                }

                ?>

            </select>

        </div>


        <button type="submit" class="btn">
            Assign Course
        </button>


    </form>


    <br>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>