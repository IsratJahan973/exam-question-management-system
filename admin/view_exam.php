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

$sql = "SELECT
            e.exam_id,
            e.course_code,
            c.course_name,
            e.exam_type,
            e.exam_date,
            e.start_time,
            e.duration,
            e.room
        FROM exam e
        LEFT JOIN course c
            ON e.course_code = c.course_code
        ORDER BY e.exam_date DESC, e.start_time DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>View Exams</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <h2>All Exams</h2>

    <table class="data-table">

        <tr>
            <th>Exam ID</th>
            <th>Course</th>
            <th>Exam Type</th>
            <th>Date</th>
            <th>Start Time</th>
            <th>Duration</th>
            <th>Room</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row["exam_id"]); ?>
                    </td>

                    <td>
                        <?php
                        echo htmlspecialchars(
                            $row["course_code"] .
                            " - " .
                            $row["course_name"]
                        );
                        ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["exam_type"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["exam_date"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["start_time"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["duration"]); ?>
                        minutes
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["room"]); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">
                    No exams found.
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