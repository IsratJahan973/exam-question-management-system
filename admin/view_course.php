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

$sql = "SELECT * FROM course";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Course List</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Course List</h2>

        <a href="add_course.php" class="btn">
            + Add Course
        </a>

    </div>


    <table class="data-table">

        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Department ID</th>
            <th>Action</th>
        </tr>


        <?php

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";

            echo "<td>".$row["course_code"]."</td>";

            echo "<td>".$row["course_name"]."</td>";

            echo "<td>".$row["dept_id"]."</td>";

            echo "<td>";

            echo "<a class='edit-btn'
                    href='edit_course.php?id=".$row["course_code"]."'>
                    Edit
                  </a>";

            echo " | ";

            echo "<a class='delete-btn'
                    href='delete_course.php?id=".$row["course_code"]."'>
                    Delete
                  </a>";

            echo "</td>";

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