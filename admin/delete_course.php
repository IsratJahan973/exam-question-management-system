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


/* Delete course */

$sql = "DELETE FROM course
        WHERE course_code='$course_code'";

if (mysqli_query($conn, $sql)) {

    header("Location: view_course.php");
    exit();

} else {

    echo "Error deleting course: "
         . mysqli_error($conn);
}
?>