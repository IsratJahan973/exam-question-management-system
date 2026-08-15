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


/* Get only this teacher's questions */

$sql = "SELECT *
        FROM question
        WHERE teacher_id='$teacher_id'
        ORDER BY question_id DESC";

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>

    <title>My Questions</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="page-container">

    <div class="page-header">

        <h2>My Questions</h2>

        <a href="add_question.php" class="btn">
            + Add Question
        </a>

    </div>


    <table class="data-table">

        <tr>

            <th>Question ID</th>
            <th>Question</th>
            <th>Course Code</th>
            <th>Marks</th>
            <th>Semester</th>
            <th>Question Type</th>
            <th>Action</th>

        </tr>


        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>".$row["question_id"]."</td>";

                echo "<td>".$row["question_text"]."</td>";

                echo "<td>".$row["course_code"]."</td>";

                echo "<td>".$row["marks"]."</td>";

                echo "<td>".$row["semester"]."</td>";

                echo "<td>".$row["question_type"]."</td>";

                echo "<td>";

                echo "<a class='edit-btn'
                        href='edit_question.php?id=".$row["question_id"]."'>
                        Edit
                      </a>";

                echo " | ";

                echo "<a class='delete-btn'
                        href='delete_question.php?id=".$row["question_id"]."'
                        onclick=\"return confirm('Are you sure you want to delete this question?');\">
                        Delete
                      </a>";

                echo "</td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";

            echo "<td colspan='7'>
                    No questions found.
                  </td>";

            echo "</tr>";
        }

        ?>

    </table>


    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>