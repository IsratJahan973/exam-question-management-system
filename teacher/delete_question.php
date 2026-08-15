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

$user_id = $_SESSION["user_id"];

/* Get teacher ID */

$sql = "SELECT teacher_id
        FROM teacher
        WHERE user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher not found.";
    exit();
}

$teacher = mysqli_fetch_assoc($result);
$teacher_id = $teacher["teacher_id"];


/* Check question ID */

if (!isset($_GET["id"])) {
    header("Location: view_question.php");
    exit();
}

$question_id = $_GET["id"];


/* Delete only this teacher's question */

$sql = "DELETE FROM question
        WHERE question_id='$question_id'
        AND teacher_id='$teacher_id'";

if (mysqli_query($conn, $sql)) {

    header("Location: view_question.php");
    exit();

} else {

    echo "Error deleting question: " . mysqli_error($conn);
}
?>