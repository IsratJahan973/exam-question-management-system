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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST["student_id"];
    $user_id = $_POST["user_id"];
    $student_name = $_POST["student_name"];
    $email = $_POST["email"];
    $dept_id = $_POST["dept_id"];
    $semester = $_POST["semester"];
    $username = $_POST["username"];
    $password = $_POST["password"];

    /* Check User ID */
    $check = "SELECT * FROM user_table
              WHERE user_id='$user_id'";

    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {

        echo "<p style='color:red;'>User ID already exists!</p>";

    } else {

        /* Create login account */
        $sql1 = "INSERT INTO user_table
                 (user_id, user_name, password, role)
                 VALUES
                 ('$user_id', '$username', '$password', 'student')";

        if (mysqli_query($conn, $sql1)) {

            /* Create student */
            $sql2 = "INSERT INTO student
                     (student_id, user_id, student_name,
                      email, dept_id, semester)
                     VALUES
                     ('$student_id', '$user_id', '$student_name',
                      '$email', '$dept_id', '$semester')";

            if (mysqli_query($conn, $sql2)) {

                echo "<p style='color:green;'>
                      Student added successfully!
                      </p>";

            } else {

                echo "Student Error: " . mysqli_error($conn);
            }

        } else {

            echo "User Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Student</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="form-container">

    <h2>Add New Student</h2>

    <form method="POST">

        <div class="form-row">

            <label>Student ID</label>

            <input type="text" name="student_id" required>

        </div>


        <div class="form-row">

            <label>User ID</label>

            <input type="number"
                   name="user_id"
                   required>

        </div>


        <div class="form-row">

            <label>Student Name</label>

            <input type="text"
                   name="student_name"
                   required>

        </div>


        <div class="form-row">

            <label>Email</label>

            <input type="email"
                   name="email"
                   required>

        </div>


        <div class="form-row">

            <label>Department ID</label>

            <input type="text"
                   name="dept_id"
                   required>

        </div>


        <div class="form-row">

            <label>Semester</label>

            <input type="text"
                   name="semester"
                   required>

        </div>


        <h3>Login Information</h3>


        <div class="form-row">

            <label>Username</label>

            <input type="text"
                   name="username"
                   required>

        </div>


        <div class="form-row">

            <label>Password</label>

            <input type="password"
                   name="password"
                   required>

        </div>


        <button type="submit" class="btn">
            Add Student
        </button>

    </form>


    <a href="view_student.php" class="back-link">
        ← Back to Students
    </a>

</div>

</body>

</html>