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
    header("Location: view_teacher.php");
    exit();
}

$teacher_id = $_GET["id"];


/* Find the teacher's user_id first */

$sql = "SELECT user_id FROM teacher
        WHERE teacher_id='$teacher_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {

    echo "Teacher not found!";
    exit();

}

$row = mysqli_fetch_assoc($result);

$user_id = $row["user_id"];


/* Delete teacher */

$sql = "DELETE FROM teacher
        WHERE teacher_id='$teacher_id'";

if (mysqli_query($conn, $sql)) {

    /*
    Delete the teacher's login account too
    */

    $sql2 = "DELETE FROM user_table
             WHERE user_id='$user_id'";

    mysqli_query($conn, $sql2);

    header("Location: view_teacher.php");
    exit();

} else {

    echo "Error deleting teacher: "
         . mysqli_error($conn);

}
?>