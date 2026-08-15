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

if (!isset($_GET["id"])) {
    header("Location: view_course.php");
    exit();
}

$course_code = $_GET["id"];


/* Get course information */

$sql = "SELECT * FROM course
        WHERE course_code='$course_code'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Course not found!";
    exit();
}

$row = mysqli_fetch_assoc($result);


/* Update course */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $course_name = $_POST["course_name"];
    $dept_id = $_POST["dept_id"];

    $sql = "UPDATE course SET
            course_name='$course_name',
            dept_id='$dept_id'
            WHERE course_code='$course_code'";

    if (mysqli_query($conn, $sql)) {

        echo "<p style='color:green;'>
              Course updated successfully!
              </p>";

        /* Get updated data */

        $sql = "SELECT * FROM course
                WHERE course_code='$course_code'";

        $result = mysqli_query($conn, $sql);

        $row = mysqli_fetch_assoc($result);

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

    <title>Edit Course</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Edit Course</h2>

    <form method="POST">

        <div class="form-row">

            <label>Course Code</label>

            <input type="text"
                   value="<?php echo $row["course_code"]; ?>"
                   readonly>

        </div>


        <div class="form-row">

            <label>Course Name</label>

            <input type="text"
                   name="course_name"
                   value="<?php echo $row["course_name"]; ?>"
                   required>

        </div>


        <div class="form-row">

            <label>Department ID</label>

            <input type="text"
                   name="dept_id"
                   value="<?php echo $row["dept_id"]; ?>"
                   required>

        </div>


        <button type="submit" class="btn">
            Update Course
        </button>

    </form>


    <a href="view_course.php" class="back-link">
        ← Back to Courses
    </a>

</div>

</body>

</html>