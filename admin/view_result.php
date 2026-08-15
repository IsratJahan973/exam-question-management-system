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
            r.result_id,
            r.student_id,
            s.student_name,
            e.course_code,
            c.course_name,
            e.exam_type,
            e.exam_date,
            r.marks,
            r.grade
        FROM result r
        LEFT JOIN student s
            ON r.student_id = s.student_id
        LEFT JOIN exam e
            ON r.exam_id = e.exam_id
        LEFT JOIN course c
            ON e.course_code = c.course_code
        ORDER BY e.exam_date DESC, r.student_id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>View Results</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <h2>All Student Results</h2>

    <table class="data-table">

        <tr>
            <th>Student ID</th>
            <th>Student Name</th>
            <th>Course</th>
            <th>Exam</th>
            <th>Date</th>
            <th>Marks</th>
            <th>Grade</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($row["student_id"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["student_name"]); ?>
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
                        <?php echo htmlspecialchars($row["marks"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["grade"]); ?>
                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">
                    No results found.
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