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

$sql = "SELECT * FROM student";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student List</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Student List</h2>

        <a href="add_student.php" class="btn">
            + Add Student
        </a>

    </div>

    <table class="data-table">

        <tr>
            <th>Student ID</th>
            <th>User ID</th>
            <th>Student Name</th>
            <th>Email</th>
            <th>Department ID</th>
            <th>Semester</th>
            <th>Action</th>
        </tr>

        <?php

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";

            echo "<td>".$row["student_id"]."</td>";

            echo "<td>".$row["user_id"]."</td>";

            echo "<td>".$row["student_name"]."</td>";

            echo "<td>".$row["email"]."</td>";

            echo "<td>".$row["dept_id"]."</td>";

            echo "<td>".$row["semester"]."</td>";

            echo "<td>";

            echo "<a class='edit-btn'
                    href='edit_student.php?id=".$row["student_id"]."'>
                    Edit
                  </a>";

            echo " | ";

            echo "<a class='delete-btn'
                    href='delete_student.php?id=".$row["student_id"]."'>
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