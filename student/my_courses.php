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


/* Get enrolled courses */

$sql = "SELECT
            c.course_code,
            c.course_name,
            c.dept_id
        FROM student_course sc
        INNER JOIN course c
            ON sc.course_code = c.course_code
        WHERE sc.student_id='$student_id'
        ORDER BY c.course_code";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Courses</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">
        <h2>My Courses</h2>
    </div>

    <table class="data-table">

        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Department</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["course_code"]."</td>";
                echo "<td>".$row["course_name"]."</td>";
                echo "<td>".$row["dept_id"]."</td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";
            echo "<td colspan='3'>No courses found.</td>";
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