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

$student = null;
$courses = [];
$results = [];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = trim($_POST["student_id"]);

    /* Find student */

    $sql = "SELECT *
            FROM student
            WHERE student_id='$student_id'";

    $student_result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($student_result) > 0) {

        $student = mysqli_fetch_assoc($student_result);

        /* Get student's courses */

        $sql = "SELECT c.course_code, c.course_name
                FROM student_course sc
                INNER JOIN course c
                ON sc.course_code = c.course_code
                WHERE sc.student_id='$student_id'
                ORDER BY c.course_code";

        $course_result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($course_result)) {
            $courses[] = $row;
        }

        /* Get student's results */

        $sql = "SELECT
                    e.course_code,
                    e.exam_type,
                    e.exam_date,
                    r.marks,
                    r.grade
                FROM result r
                INNER JOIN exam e
                ON r.exam_id = e.exam_id
                WHERE r.student_id='$student_id'
                ORDER BY e.exam_date DESC";

        $result_result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result_result)) {
            $results[] = $row;
        }

    } else {

        $error = "No student found with this Student ID.";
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

    <div class="page-header">

        <h2>Search Student</h2>

    </div>


    <!-- Search Form -->

    <div class="form-container">

        <form method="POST">

            <div class="form-row">

                <label>Student ID</label>

                <input
                    type="text"
                    name="student_id"
                    placeholder="Example: 2024-3-60-192"
                    required
                >

            </div>

            <button type="submit" class="btn">
                Search
            </button>

        </form>

    </div>


    <?php if ($error != "") { ?>

        <div class="error-message">

            <?php echo $error; ?>

        </div>

    <?php } ?>


    <?php if ($student != null) { ?>


        <!-- Student Details -->

        <div class="dashboard-section">

            <h3>Student Details</h3>

            <table class="data-table">

                <tr>
                    <th>Student ID</th>
                    <td><?php echo $student["student_id"]; ?></td>
                </tr>

                <tr>
                    <th>User ID</th>
                    <td><?php echo $student["user_id"]; ?></td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td><?php echo $student["student_name"]; ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo $student["email"]; ?></td>
                </tr>

                <tr>
                    <th>Department</th>
                    <td><?php echo $student["dept_id"]; ?></td>
                </tr>

                <tr>
                    <th>Semester</th>
                    <td><?php echo $student["semester"]; ?></td>
                </tr>

            </table>

        </div>


        <!-- Courses -->

        <div class="dashboard-section">

            <h3>Enrolled Courses</h3>

            <table class="data-table">

                <tr>

                    <th>Course Code</th>
                    <th>Course Name</th>

                </tr>


                <?php

                if (count($courses) > 0) {

                    foreach ($courses as $course) {

                        echo "<tr>";

                        echo "<td>".$course["course_code"]."</td>";

                        echo "<td>".$course["course_name"]."</td>";

                        echo "</tr>";
                    }

                } else {

                    echo "<tr>";

                    echo "<td colspan='2'>
                            No courses found.
                          </td>";

                    echo "</tr>";
                }

                ?>

            </table>

        </div>


        <!-- Results -->

        <div class="dashboard-section">

            <h3>Exam Results</h3>

            <table class="data-table">

                <tr>

                    <th>Course</th>
                    <th>Exam Type</th>
                    <th>Date</th>
                    <th>Marks</th>
                    <th>Grade</th>

                </tr>


                <?php

                if (count($results) > 0) {

                    foreach ($results as $row) {

                        echo "<tr>";

                        echo "<td>".$row["course_code"]."</td>";

                        echo "<td>".$row["exam_type"]."</td>";

                        echo "<td>".$row["exam_date"]."</td>";

                        echo "<td>".$row["marks"]."</td>";

                        echo "<td>".$row["grade"]."</td>";

                        echo "</tr>";
                    }

                } else {

                    echo "<tr>";

                    echo "<td colspan='5'>
                            No exam results found.
                          </td>";

                    echo "</tr>";
                }

                ?>

            </table>

        </div>


    <?php } ?>


    <a href="dashboard.php">← Back to Dashboard</a>
</div>

</body>

</html>