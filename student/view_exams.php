<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

/* Get student ID */

$sql = "SELECT student_id
        FROM student
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("Student record not found.");
}

$student = mysqli_fetch_assoc($result);
$student_id = $student["student_id"];


/* Get exams for enrolled courses */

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
        INNER JOIN course c
            ON e.course_code = c.course_code
        INNER JOIN student_course sc
            ON e.course_code = sc.course_code
        WHERE sc.student_id='$student_id'
        ORDER BY e.exam_date, e.start_time";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Exam Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Exams</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <h2>My Exams</h2>

    <table class="data-table">

        <tr>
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
                        <?php echo htmlspecialchars($row["duration"]); ?> minutes
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["room"]); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>

                <td colspan="6">
                    No exams available for your enrolled courses.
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