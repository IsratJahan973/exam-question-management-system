<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "teacher") {
    header("Location: ../login.php");
    exit();
}

$student = null;
$courses = null;
$results = null;

if (isset($_POST["search"])) {

    $student_id = mysqli_real_escape_string(
        $conn,
        $_POST["student_id"]
    );

    /* Student information */

    $sql = "SELECT student_id, student_name, email, dept_id
            FROM student
            WHERE student_id='$student_id'";

    $student_result = mysqli_query($conn, $sql);

    if (!$student_result) {
        die("Database Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($student_result) > 0) {

        $student = mysqli_fetch_assoc($student_result);

        /* Student courses */

        $sql = "SELECT
                    c.course_code,
                    c.course_name,
                    c.dept_id
                FROM student_course sc
                INNER JOIN course c
                    ON sc.course_code = c.course_code
                WHERE sc.student_id='$student_id'
                ORDER BY c.course_code";

        $courses = mysqli_query($conn, $sql);

        if (!$courses) {
            die("Course Error: " . mysqli_error($conn));
        }

        /* Student results */

        $sql = "SELECT
                    e.course_code,
                    c.course_name,
                    e.exam_type,
                    e.exam_date,
                    r.marks,
                    r.grade
                FROM result r
                INNER JOIN exam e
                    ON r.exam_id = e.exam_id
                INNER JOIN course c
                    ON e.course_code = c.course_code
                WHERE r.student_id='$student_id'
                ORDER BY e.exam_date DESC";

        $results = mysqli_query($conn, $sql);

        if (!$results) {
            die("Result Error: " . mysqli_error($conn));
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Search Student</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <h2>Search Student by ID</h2>

    <form method="POST">

        <label>Student ID</label>

        <input
            type="text"
            name="student_id"
            placeholder="Enter Student ID"
            required
        >

        <button type="submit" name="search">
            Search
        </button>

    </form>

    <br>

    <?php if (isset($_POST["search"])): ?>

        <?php if ($student): ?>

            <h3>Student Details</h3>

            <table class="data-table">

                <tr>
                    <th>Student ID</th>
                    <td>
                        <?php echo htmlspecialchars($student["student_id"]); ?>
                    </td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td>
                        <?php echo htmlspecialchars($student["student_name"]); ?>
                    </td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>
                        <?php echo htmlspecialchars($student["email"]); ?>
                    </td>
                </tr>

                <tr>
                    <th>Department</th>
                    <td>
                        <?php echo htmlspecialchars($student["dept_id"]); ?>
                    </td>
                </tr>

            </table>


            <h3>Enrolled Courses</h3>

            <table class="data-table">

                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Department</th>
                </tr>

                <?php if (mysqli_num_rows($courses) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($courses)): ?>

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
                            No courses found.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>


            <h3>Results</h3>

            <table class="data-table">

                <tr>
                    <th>Course</th>
                    <th>Exam</th>
                    <th>Date</th>
                    <th>Marks</th>
                    <th>Grade</th>
                </tr>

                <?php if (mysqli_num_rows($results) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($results)): ?>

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
                                <?php echo htmlspecialchars($row["marks"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["grade"]); ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">
                            No results found.
                        </td>
                    </tr>

                <?php endif; ?>

            </table>

        <?php else: ?>

            <p>
                <strong>Student not found.</strong>
            </p>

        <?php endif; ?>

    <?php endif; ?>

    <br>

    <a href="dashboard.php">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>