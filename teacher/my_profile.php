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

$sql = "SELECT t.teacher_id, t.teacher_name, t.email, t.dept_id
        FROM teacher t
        WHERE t.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher profile not found.";
    exit();
}

$teacher = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Profile</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>My Profile</h2>

    </div>

    <div class="dashboard-section">

        <table class="data-table">

            <tr>
                <th>Teacher ID</th>
                <td><?php echo $teacher["teacher_id"]; ?></td>
            </tr>

            <tr>
                <th>Name</th>
                <td><?php echo $teacher["teacher_name"]; ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo $teacher["email"]; ?></td>
            </tr>

            <tr>
                <th>Department</th>
                <td><?php echo $teacher["dept_id"]; ?></td>
            </tr>

        </table>

    </div>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>