<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "student") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

/* Get student ID */

$sql = "SELECT student_id
        FROM student
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Student not found.";
    exit();
}

$student = mysqli_fetch_assoc($result);
$student_id = $student["student_id"];


/* Get student's results */

$sql = "SELECT
            r.result_id,
            r.marks,
            r.grade,
            e.exam_type,
            e.exam_date,
            e.course_code,
            c.course_name
        FROM result r
        INNER JOIN exam e
            ON r.exam_id = e.exam_id
        INNER JOIN course c
            ON e.course_code = c.course_code
        WHERE r.student_id='$student_id'
        ORDER BY e.exam_date DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>My Results</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="page-container">

    <div class="page-header">
        <h2>My Results</h2>
    </div>

    <table class="data-table">

        <tr>
            <th>Course</th>
            <th>Exam Type</th>
            <th>Date</th>
            <th>Marks</th>
            <th>Grade</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["course_code"]." - ".$row["course_name"]."</td>";
                echo "<td>".$row["exam_type"]."</td>";
                echo "<td>".$row["exam_date"]."</td>";
                echo "<td>".$row["marks"]."</td>";
                echo "<td>".$row["grade"]."</td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";
            echo "<td colspan='5'>No results available.</td>";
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