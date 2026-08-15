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

$teacher = null;
$courses = [];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id = trim($_POST["teacher_id"]);

    /* Find teacher */

    $sql = "SELECT *
            FROM teacher
            WHERE teacher_id='$teacher_id'";

    $teacher_result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($teacher_result) > 0) {

        $teacher = mysqli_fetch_assoc($teacher_result);

        /* Get teacher's courses */

        $sql = "SELECT c.course_code, c.course_name
                FROM teacher_course tc
                INNER JOIN course c
                ON tc.course_code = c.course_code
                WHERE tc.teacher_id='$teacher_id'
                ORDER BY c.course_code";

        $course_result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($course_result)) {
            $courses[] = $row;
        }

    } else {

        $error = "No teacher found with this Teacher ID.";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

    <title>Search Teacher</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Search Teacher</h2>

    </div>


    <!-- Search Form -->

    <div class="form-container">

        <form method="POST">

            <div class="form-row">

                <label>Teacher ID</label>

                <input
                    type="text"
                    name="teacher_id"
                    placeholder="Enter Teacher ID"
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


    <?php if ($teacher != null) { ?>


        <!-- Teacher Details -->

        <div class="dashboard-section">

            <h3>Teacher Details</h3>

            <table class="data-table">

                <tr>
                    <th>Teacher ID</th>
                    <td><?php echo $teacher["teacher_id"]; ?></td>
                </tr>

                <tr>
                    <th>User ID</th>
                    <td><?php echo $teacher["user_id"]; ?></td>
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


        <!-- Courses -->

        <div class="dashboard-section">

            <h3>Assigned Courses</h3>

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
                            No courses assigned.
                          </td>";

                    echo "</tr>";
                }

                ?>

            </table>

        </div>


    <?php } ?>


    <a href="index.php" class="back-link">
        ← Back to Admin
    </a>

</div>

</body>

</html>