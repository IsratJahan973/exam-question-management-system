<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $message = "Please enter username and password.";
    }
    else {

        $sql = "SELECT * FROM user_table
                WHERE user_name='$username'
                AND password='$password'";

        $result = mysqli_query($conn, $sql);

        if (!$result) {
            die("SQL Error: " . mysqli_error($conn));
        }

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            $_SESSION["user_id"] = $row["user_id"];
            $_SESSION["username"] = $row["user_name"];
            $_SESSION["role"] = $row["role"];

            if ($row["role"] == "admin") {
                header("Location: /exam_question_managementsystem/admin/dashboard.php");
                exit();
            }

            elseif ($row["role"] == "teacher") {
                header("Location: /exam_question_managementsystem/teacher/dashboard.php");
                exit();
            }

            elseif ($row["role"] == "student") {
                header("Location: /exam_question_managementsystem/student/dashboard.php");
                exit();
            }

        }
        else {
            $message = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <h2>Exam & Question Bank Management System</h2>

    <form method="POST" action="login.php">

        <div class="form-group">

            <label>Username</label>

            <input type="text"
                   name="username"
                   required>

        </div>


        <div class="form-group">

            <label>Password</label>

            <input type="password"
                   name="password"
                   required>

        </div>


        <button type="submit" class="btn">
            Login
        </button>

    </form>

</div>

</body>
</html>