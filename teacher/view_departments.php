<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$sql = "SELECT dept_id, dept_name
        FROM department
        ORDER BY dept_id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>View Departments</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <h2>Departments</h2>

    <table class="data-table">

        <tr>
            <th>Department ID</th>
            <th>Department Name</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row["dept_id"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["dept_name"]); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>

                <td colspan="2">
                    No departments found.
                </td>

            </tr>

        <?php endif; ?>

    </table>

    <br>

    <a href="dashboard.php">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>