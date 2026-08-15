<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "teacher") {
    header("Location: ../login.php");
    exit();
}


/* Get teacher ID */

$user_id = $_SESSION["user_id"];

$sql = "SELECT teacher_id
        FROM teacher
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher account not found!";
    exit();
}

$teacher = mysqli_fetch_assoc($result);

$teacher_id = $teacher["teacher_id"];


/* Add exam */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $course_code = $_POST["course_code"];
    $exam_type = $_POST["exam_type"];
    $exam_date = $_POST["exam_date"];
    $start_time = $_POST["start_time"];
    $duration = $_POST["duration"];
    $room = $_POST["room"];


    $sql = "INSERT INTO exam
            (course_code, teacher_id, exam_type,
             exam_date, start_time, duration, room)

            VALUES
            ('$course_code', '$teacher_id', '$exam_type',
             '$exam_date', '$start_time', '$duration', '$room')";


    if (mysqli_query($conn, $sql)) {

        echo "<p style='color:green;'>
              Exam added successfully!
              </p>";

    } else {

        echo "<p style='color:red;'>
              Error: " . mysqli_error($conn) . "
              </p>";
    }
}


/* Get courses assigned to this teacher */

$sql = "SELECT c.course_code, c.course_name
        FROM course c
        INNER JOIN teacher_course tc
        ON c.course_code = tc.course_code
        WHERE tc.teacher_id='$teacher_id'";

$course_result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Exam</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Add New Exam</h2>


    <form method="POST">


        <div class="form-row">

            <label>Course</label>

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


        <div class="form-row">

            <label>Exam Type</label>

            <select name="exam_type" required>

                <option value="">
                    -- Select Exam Type --
                </option>

                <option value="quiz">
                    Quiz
                </option>

                <option value="midterm">
                    Midterm
                </option>

                <option value="final">
                    Final
                </option>

            </select>

        </div>


        <div class="form-row">

            <label>Exam Date</label>

            <input type="date"
                   name="exam_date"
                   required>

        </div>


        <div class="form-row">

            <label>Start Time</label>

            <input type="time"
                   name="start_time"
                   required>

        </div>


        <div class="form-row">

            <label>Duration (minutes)</label>

            <input type="number"
                   name="duration"
                   min="1"
                   required>

        </div>


        <div class="form-row">

            <label>Room</label>

            <input type="text"
                   name="room"
                   placeholder="Room 402"
                   required>

        </div>


        <button type="submit" class="btn">
            Add Exam
        </button>

    </form>


    <br>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>