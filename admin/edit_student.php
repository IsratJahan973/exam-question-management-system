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


/* Get student information */

$sql = "SELECT * FROM student
        WHERE student_id='$student_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Student not found!";
    exit();
}

$row = mysqli_fetch_assoc($result);

$old_user_id = $row["user_id"];


/* When form is submitted */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_user_id = $_POST["user_id"];
    $student_name = $_POST["student_name"];
    $email = $_POST["email"];
    $dept_id = $_POST["dept_id"];
    $semester = $_POST["semester"];


    /* Check if User ID is changed */

    if ($new_user_id != $old_user_id) {

        $check = "SELECT * FROM user_table
                  WHERE user_id='$new_user_id'";

        $check_result = mysqli_query($conn, $check);

        if (mysqli_num_rows($check_result) > 0) {

            echo "<p style='color:red;'>
                  User ID already exists!
                  </p>";

        } else {

            /*
            ON UPDATE CASCADE will automatically
            update student.user_id
            */

            $sql1 = "UPDATE user_table
                     SET user_id='$new_user_id'
                     WHERE user_id='$old_user_id'";

            if (mysqli_query($conn, $sql1)) {

                $old_user_id = $new_user_id;

                echo "<p style='color:green;'>
                      User ID updated successfully!
                      </p>";

            } else {

                echo "User ID Error: "
                     . mysqli_error($conn);
            }
        }
    }


    /* Update student information */

    $sql2 = "UPDATE student SET
             student_name='$student_name',
             email='$email',
             dept_id='$dept_id',
             semester='$semester'
             WHERE student_id='$student_id'";

    if (mysqli_query($conn, $sql2)) {

        echo "<p style='color:green;'>
              Student updated successfully!
              </p>";

    } else {

        echo "Student Error: "
             . mysqli_error($conn);
    }


    /* Get updated information */

    $sql = "SELECT * FROM student
            WHERE student_id='$student_id'";

    $result = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Edit Student</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Edit Student</h2>

    <form method="POST">

        <div class="form-row">

            <label>Student ID</label>

            <input type="text"
                   value="<?php echo $row["student_id"]; ?>"
                   readonly>

        </div>


        <div class="form-row">

            <label>User ID</label>

            <input type="number"
                   name="user_id"
                   value="<?php echo $row["user_id"]; ?>"
                   required>

        </div>


        <div class="form-row">

            <label>Student Name</label>

            <input type="text"
                   name="student_name"
                   value="<?php echo $row["student_name"]; ?>"
                   required>

        </div>


        <div class="form-row">

            <label>Email</label>

            <input type="email"
                   name="email"
                   value="<?php echo $row["email"]; ?>"
                   required>

        </div>


        <div class="form-row">

            <label>Department ID</label>

            <input type="text"
                   name="dept_id"
                   value="<?php echo $row["dept_id"]; ?>"
                   required>

        </div>


        <div class="form-row">

            <label>Semester</label>

            <input type="text"
                   name="semester"
                   value="<?php echo $row["semester"]; ?>"
                   required>

        </div>


        <button type="submit" class="btn">
            Update Student
        </button>

    </form>


    <a href="view_student.php" class="back-link">
        ← Back to Students
    </a>

</div>

</body>

</html>