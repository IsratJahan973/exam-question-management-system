<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

/* Find teacher ID */

$sql = "SELECT teacher_id
        FROM teacher
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
    die("Teacher record not found.");
}

$teacher = mysqli_fetch_assoc($result);

$teacher_id = $teacher["teacher_id"];


/* Find teacher's courses */

$sql = "SELECT
            c.course_code,
            c.course_name,
            c.dept_id
        FROM teacher_course tc
        INNER JOIN course c
            ON tc.course_code = c.course_code
        WHERE tc.teacher_id='$teacher_id'
        ORDER BY c.course_code";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Course Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>My Courses</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <h2>My Courses</h2>

    <table class="data-table">

        <tr>
            <th>Course Code</th>
            <th>Course Name</th>
            <th>Department</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row["course_code"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["course_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["dept_id"]); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="3">
                    No courses assigned to you.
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