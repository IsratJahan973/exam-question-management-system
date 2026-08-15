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


/* Get results for this teacher's exams */

$sql = "SELECT
            r.result_id,
            r.student_id,
            s.student_name AS student_name,
            e.course_code,
            c.course_name,
            e.exam_type,
            e.exam_date,
            r.marks,
            r.grade
        FROM result r
        INNER JOIN student s
            ON r.student_id = s.student_id
        INNER JOIN exam e
            ON r.exam_id = e.exam_id
        INNER JOIN course c
            ON e.course_code = c.course_code
        WHERE e.teacher_id='$teacher_id'
        ORDER BY e.exam_date DESC, r.student_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Student Results</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Student Results</h2>

    </div>

    <table class="data-table">

        <tr>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Course</th>
            <th>Exam</th>
            <th>Date</th>
            <th>Marks</th>
            <th>Grade</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["student_id"]."</td>";

                echo "<td>".$row["student_name"]."</td>";

                echo "<td>".$row["course_code"]." - ".$row["course_name"]."</td>";

                echo "<td>".$row["exam_type"]."</td>";

                echo "<td>".$row["exam_date"]."</td>";

                echo "<td>".$row["marks"]."</td>";

                echo "<td>".$row["grade"]."</td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";

            echo "<td colspan='7'>No results available.</td>";

            echo "</tr>";
        }

        ?>

    </table>

    <br>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>