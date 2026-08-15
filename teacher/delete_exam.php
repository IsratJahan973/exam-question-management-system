<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "teacher") {
    header("Location: ../login.php");
    exit();
}


/* Get logged-in teacher ID */

$user_id = $_SESSION["user_id"];

$sql = "SELECT teacher_id
        FROM teacher
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher account not found!";
    exit();
}

$teacher = mysqli_fetch_assoc($result);
$teacher_id = $teacher["teacher_id"];


/* Check exam ID */

if (!isset($_GET["id"])) {
    header("Location: view_exam.php");
    exit();
}

$exam_id = $_GET["id"];


/* Delete only the teacher's own exam */

$sql = "DELETE FROM exam
        WHERE exam_id='$exam_id'
        AND teacher_id='$teacher_id'";

if (mysqli_query($conn, $sql)) {

    header("Location: view_exam.php");
    exit();

} else {

    echo "Error deleting exam: " . mysqli_error($conn);
}
?>