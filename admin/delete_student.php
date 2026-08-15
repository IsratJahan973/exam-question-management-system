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
    header("Location: view_student.php");
    exit();
}

$student_id = $_GET["id"];


/* Find the student's user_id */

$sql = "SELECT user_id FROM student
        WHERE student_id='$student_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Student not found!";
    exit();
}

$row = mysqli_fetch_assoc($result);

$user_id = $row["user_id"];


/* Delete student */

$sql = "DELETE FROM student
        WHERE student_id='$student_id'";

if (mysqli_query($conn, $sql)) {

    /*
    Delete the student's login account too
    */

    $sql2 = "DELETE FROM user_table
             WHERE user_id='$user_id'";

    mysqli_query($conn, $sql2);

    header("Location: view_student.php");
    exit();

} else {

    echo "Error deleting student: "
         . mysqli_error($conn);
}
?>