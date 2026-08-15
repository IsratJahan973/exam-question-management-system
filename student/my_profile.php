<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT student_id, student_name, email, dept_id
        FROM student
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("Student profile not found.");
}

$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="page-container">

    <h2>My Profile</h2>

    <table class="data-table">

        <tr>
            <th>Student ID</th>
            <td><?php echo htmlspecialchars($student["student_id"]); ?></td>
        </tr>

        <tr>
            <th>Name</th>
            <td><?php echo htmlspecialchars($student["student_name"]); ?></td>
        </tr>

        <tr>
            <th>Email</th>
            <td><?php echo htmlspecialchars($student["email"]); ?></td>
        </tr>

        <tr>
            <th>Department</th>
            <td><?php echo htmlspecialchars($student["dept_id"]); ?></td>
        </tr>

    </table>

    <br>

    <a href="dashboard.php">← Back to Dashboard</a>

</div>

</body>

</html>