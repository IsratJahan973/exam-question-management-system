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

$sql = "SELECT * FROM teacher";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Teacher List</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="page-container">

    <div class="page-header">
        <h2>Teacher List</h2>

        <a href="add_teacher.php" class="btn">
            + Add Teacher
        </a>
    </div>


    <table class="data-table">

        <tr>
            <th>Teacher ID</th>
            <th>Teacher Name</th>
            <th>User ID</th>
            <th>Initial</th>
            <th>Email</th>
            <th>Designation</th>
            <th>Department ID</th>
            <th>Action</th>
        </tr>


        <?php

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<tr>";

            echo "<td>".$row["teacher_id"]."</td>";

            echo "<td>".$row["teacher_name"]."</td>";

            echo "<td>".$row["user_id"]."</td>";

            echo "<td>".$row["initial"]."</td>";

            echo "<td>".$row["email"]."</td>";

            echo "<td>".$row["designation"]."</td>";

            echo "<td>".$row["dept_id"]."</td>";

            echo "<td>";

            echo "<a class='edit-btn'
                    href='edit_teacher.php?id=".$row["teacher_id"]."'>
                    Edit
                  </a>";

            echo " | ";

            echo "<a class='delete-btn'
                    href='delete_teacher.php?id=".$row["teacher_id"]."'>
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