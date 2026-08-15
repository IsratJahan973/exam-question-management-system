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

$sql = "SELECT * FROM question";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Question List</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Question List</h2>

    </div>


    <table class="data-table">

        <tr>

            <th>Question ID</th>
            <th>Question</th>
            <th>Course Code</th>
            <th>Teacher ID</th>
            <th>Marks</th>
            <th>Semester</th>
            <th>Question Type</th>

        </tr>


        <?php

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";

            echo "<td>".$row["question_id"]."</td>";

            echo "<td>".$row["question_text"]."</td>";

            echo "<td>".$row["course_code"]."</td>";

            echo "<td>".$row["teacher_id"]."</td>";

            echo "<td>".$row["marks"]."</td>";

            echo "<td>".$row["semester"]."</td>";

            echo "<td>".$row["question_type"]."</td>";

            echo "</tr>";
        }

        ?>

    </table>


    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>