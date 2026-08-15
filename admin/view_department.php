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

$sql = "SELECT * FROM department ORDER BY dept_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>

    <title>Department List</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Department List</h2>

    </div>

    <table class="data-table">

        <tr>
            <th>Department ID</th>
            <th>Department Name</th>
        </tr>

        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["dept_id"]."</td>";

                echo "<td>".$row["dept_name"]."</td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";

            echo "<td colspan='2'>No departments found.</td>";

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