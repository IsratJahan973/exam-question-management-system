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


/* Get questions from enrolled courses only */

$sql = "SELECT
            q.question_id,
            q.question_text,
            q.course_code,
            c.course_name,
            q.marks,
            q.semester,
            q.question_type
        FROM question q
        INNER JOIN course c
            ON q.course_code = c.course_code
        INNER JOIN student_course sc
            ON q.course_code = sc.course_code
        WHERE sc.student_id='$student_id'
        ORDER BY q.question_id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Questions</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Questions</h2>

    </div>

    <table class="data-table">

        <tr>
            <th>Question ID</th>
            <th>Question</th>
            <th>Course</th>
            <th>Marks</th>
            <th>Semester</th>
            <th>Type</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["question_id"]."</td>";

                echo "<td>".$row["question_text"]."</td>";

                echo "<td>".$row["course_code"]." - ".$row["course_name"]."</td>";

                echo "<td>".$row["marks"]."</td>";

                echo "<td>".$row["semester"]."</td>";

                echo "<td>".$row["question_type"]."</td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";
            echo "<td colspan='6'>No questions available.</td>";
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