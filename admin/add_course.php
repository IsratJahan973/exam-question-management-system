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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $course_code = $_POST["course_code"];
    $course_name = $_POST["course_name"];
    $dept_id = $_POST["dept_id"];

    $sql = "INSERT INTO course
            (course_code, course_name, dept_id)
            VALUES
            ('$course_code', '$course_name', '$dept_id')";

    if (mysqli_query($conn, $sql)) {

        echo "<p style='color:green;'>
              Course added successfully!
              </p>";

    } else {

        echo "<p style='color:red;'>
              Error: " . mysqli_error($conn) . "
              </p>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Course</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Add New Course</h2>

    <form method="POST">

        <div class="form-row">

            <label>Course Code</label>

            <input type="text"
                   name="course_code"
                   placeholder="CSE302"
                   required>

        </div>


        <div class="form-row">

            <label>Course Name</label>

            <input type="text"
                   name="course_name"
                   placeholder="Database Management Systems"
                   required>

        </div>


        <div class="form-row">

            <label>Department ID</label>

            <input type="text"
                   name="dept_id"
                   placeholder="CSE"
                   required>

        </div>


        <button type="submit" class="btn">
            Add Course
        </button>

    </form>


    <a href="view_course.php" class="back-link">
        ← Back to Courses
    </a>

</div>

</body>

</html>