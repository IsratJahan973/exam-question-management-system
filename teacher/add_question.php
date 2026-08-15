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


/* Get teacher ID using logged-in user ID */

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


/* Add question */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $question_text = $_POST["question_text"];
    $course_code = $_POST["course_code"];
    $marks = $_POST["marks"];
    $semester = $_POST["semester"];
    $question_type = $_POST["question_type"];


    $sql = "INSERT INTO question
            (question_text, course_code, teacher_id,
             marks, semester, question_type)

            VALUES
            ('$question_text', '$course_code', '$teacher_id',
             '$marks', '$semester', '$question_type')";


    if (mysqli_query($conn, $sql)) {

        echo "<p style='color:green;'>
              Question added successfully!
              </p>";

    } else {

        echo "<p style='color:red;'>
              Error: " . mysqli_error($conn) . "
              </p>";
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

    <title>Add Question</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Add New Question</h2>


    <form method="POST">


        <div class="form-row">

            <label>Question</label>

            <textarea
                name="question_text"
                rows="6"
                required></textarea>

        </div>


        <div class="form-row">

            <label>Course</label>

            <select name="course_code" required>

                <option value="">
                    -- Select Course --
                </option>

                <?php

                while ($course = mysqli_fetch_assoc($course_result)) {

                    echo "<option value='".$course["course_code"]."'>";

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
                   min="1"
                   required>

        </div>


        <div class="form-row">

            <label>Semester</label>

            <input type="text"
                   name="semester"
                   placeholder="Spring 2026"
                   required>

        </div>


        <div class="form-row">

            <label>Question Type</label>

            <select name="question_type" required>

                <option value="">
                    -- Select Type --
                </option>

                <option value="MCQ">
                    MCQ
                </option>

                <option value="Short Question">
                    Short Question
                </option>

                <option value="Broad Question">
                    Broad Question
                </option>

            </select>

        </div>


        <button type="submit" class="btn">
            Add Question
        </button>


    </form>


    <br>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>