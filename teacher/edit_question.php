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


/* Check question ID */

if (!isset($_GET["id"])) {
    header("Location: view_question.php");
    exit();
}

$question_id = $_GET["id"];


/* Get only this teacher's question */

$sql = "SELECT *
        FROM question
        WHERE question_id='$question_id'
        AND teacher_id='$teacher_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Question not found or you do not have permission to edit it!";
    exit();
}

$question = mysqli_fetch_assoc($result);


/* Update question */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $question_text = $_POST["question_text"];
    $course_code = $_POST["course_code"];
    $marks = $_POST["marks"];
    $semester = $_POST["semester"];
    $question_type = $_POST["question_type"];


    $sql = "UPDATE question SET
            question_text='$question_text',
            course_code='$course_code',
            marks='$marks',
            semester='$semester',
            question_type='$question_type'
            WHERE question_id='$question_id'
            AND teacher_id='$teacher_id'";


    if (mysqli_query($conn, $sql)) {

        header("Location: view_question.php");
        exit();

    } else {

        echo "Error updating question: " . mysqli_error($conn);
    }
}


/* Get courses assigned to this teacher */

$sql = "SELECT c.course_code, c.course_name
        FROM course c
        INNER JOIN teacher_course tc
        ON c.course_code = tc.course_code
        WHERE tc.teacher_id='$teacher_id'";

$course_result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Question</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Edit Question</h2>

    <form method="POST">


        <div class="form-row">

            <label>Question ID</label>

            <input type="text"
                   value="<?php echo $question["question_id"]; ?>"
                   readonly>

        </div>


        <div class="form-row">

            <label>Question</label>

            <textarea
                name="question_text"
                rows="6"
                required><?php echo $question["question_text"]; ?></textarea>

        </div>


        <div class="form-row">

            <label>Course</label>

            <select name="course_code" required>

                <?php

                while ($course = mysqli_fetch_assoc($course_result)) {

                    $selected = "";

                    if ($course["course_code"] == $question["course_code"]) {
                        $selected = "selected";
                    }

                    echo "<option value='".$course["course_code"]."' $selected>";

                    echo $course["course_code"]
                         . " - "
                         . $course["course_name"];

                    echo "</option>";
                }

                ?>

            </select>

        </div>


        <div class="form-row">

            <label>Marks</label>

            <input type="number"
                   name="marks"
                   value="<?php echo $question["marks"]; ?>"
                   min="1"
                   required>

        </div>


        <div class="form-row">

            <label>Semester</label>

            <input type="text"
                   name="semester"
                   value="<?php echo $question["semester"]; ?>"
                   required>

        </div>


        <div class="form-row">

            <label>Question Type</label>

            <select name="question_type" required>

                <option value="MCQ"
                    <?php if ($question["question_type"] == "MCQ") echo "selected"; ?>>
                    MCQ
                </option>

                <option value="Short Question"
                    <?php if ($question["question_type"] == "Short Question") echo "selected"; ?>>
                    Short Question
                </option>

                <option value="Broad Question"
                    <?php if ($question["question_type"] == "Broad Question") echo "selected"; ?>>
                    Broad Question
                </option>

            </select>

        </div>


        <button type="submit" class="btn">
            Update Question
        </button>

    </form>


    <a href="view_question.php" class="back-link">
        ← Back to Questions
    </a>

</div>

</body>

</html>