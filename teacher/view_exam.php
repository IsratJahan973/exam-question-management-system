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

$user_id = $_SESSION["user_id"];

/* Get teacher ID */

$sql = "SELECT teacher_id
        FROM teacher
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher not found.";
    exit();
}

$teacher = mysqli_fetch_assoc($result);
$teacher_id = $teacher["teacher_id"];


/* Get only this teacher's exams */

$sql = "SELECT
            e.exam_id,
            e.course_code,
            c.course_name,
            e.exam_type,
            e.exam_date,
            e.start_time,
            e.duration,
            e.room
        FROM exam e
        LEFT JOIN course c
            ON e.course_code = c.course_code
        WHERE e.teacher_id='$teacher_id'
        ORDER BY e.exam_date, e.start_time";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Exams</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>My Exams</h2>

    </div>

    <table class="data-table">

        <tr>
            <th>Exam ID</th>
            <th>Course</th>
            <th>Exam Type</th>
            <th>Date</th>
            <th>Start Time</th>
            <th>Duration</th>
            <th>Room</th>
            <th>Action</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["exam_id"]."</td>";

                echo "<td>".$row["course_code"]." - ".$row["course_name"]."</td>";

                echo "<td>".$row["exam_type"]."</td>";

                echo "<td>".$row["exam_date"]."</td>";

                echo "<td>".$row["start_time"]."</td>";

                echo "<td>".$row["duration"]." minutes</td>";

                echo "<td>".$row["room"]."</td>";

                echo "<td>
                        <a href='edit_exam.php?id=".$row["exam_id"]."'>
                            Edit
                        </a>
                      </td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";

            echo "<td colspan='8'>No exams found.</td>";

            echo "</tr>";
        }

        ?>

    </table>

    <br>

    <a href="add_exam.php">
        + Add Exam
    </a>

    <br><br>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>