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


/* Get exam ID */

if (!isset($_GET["id"])) {
    header("Location: view_exam.php");
    exit();
}

$exam_id = $_GET["id"];


/* Get only this teacher's exam */

$sql = "SELECT *
        FROM exam
        WHERE exam_id='$exam_id'
        AND teacher_id='$teacher_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Exam not found or you do not have permission to edit it.";
    exit();
}

$exam = mysqli_fetch_assoc($result);


/* Update exam */

if (isset($_POST["update_exam"])) {

    $course_code = $_POST["course_code"];
    $exam_type = $_POST["exam_type"];
    $exam_date = $_POST["exam_date"];
    $start_time = $_POST["start_time"];
    $duration = $_POST["duration"];
    $room = $_POST["room"];

    $sql = "UPDATE exam SET
                course_code='$course_code',
                exam_type='$exam_type',
                exam_date='$exam_date',
                start_time='$start_time',
                duration='$duration',
                room='$room'
            WHERE exam_id='$exam_id'
            AND teacher_id='$teacher_id'";

    if (mysqli_query($conn, $sql)) {

        header("Location: view_exam.php");
        exit();

    } else {

        echo "Error updating exam: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Exam</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>Edit Exam</h2>

    </div>

    <form method="POST">

        <label>Course Code</label>

        <input type="text"
               name="course_code"
               value="<?php echo $exam["course_code"]; ?>"
               required>

        <br><br>


        <label>Exam Type</label>

        <select name="exam_type" required>

            <option value="quiz"
                <?php if ($exam["exam_type"] == "quiz") echo "selected"; ?>>
                Quiz
            </option>

            <option value="midterm"
                <?php if ($exam["exam_type"] == "midterm") echo "selected"; ?>>
                Midterm
            </option>

            <option value="final"
                <?php if ($exam["exam_type"] == "final") echo "selected"; ?>>
                Final
            </option>

        </select>

        <br><br>


        <label>Exam Date</label>

        <input type="date"
               name="exam_date"
               value="<?php echo $exam["exam_date"]; ?>"
               required>

        <br><br>


        <label>Start Time</label>

        <input type="time"
               name="start_time"
               value="<?php echo $exam["start_time"]; ?>"
               required>

        <br><br>


        <label>Duration (minutes)</label>

        <input type="number"
               name="duration"
               value="<?php echo $exam["duration"]; ?>"
               required>

        <br><br>


        <label>Room</label>

        <input type="text"
               name="room"
               value="<?php echo $exam["room"]; ?>"
               required>

        <br><br>


        <button type="submit" name="update_exam">
            Update Exam
        </button>

    </form>

    <br>

    <a href="view_exam.php">
        ← Back to Exams
    </a>

</div>

</body>

</html>