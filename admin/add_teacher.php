<?php
session_start();
require "../db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

// Check role
if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}

// Form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $teacher_id   = $_POST["teacher_id"];
    $user_id      = $_POST["user_id"];
    $teacher_name = $_POST["teacher_name"];
    $initial      = $_POST["initial"];
    $email        = $_POST["email"];
    $designation  = $_POST["designation"];
    $dept_id      = $_POST["dept_id"];

    $username     = $_POST["username"];
    $password     = $_POST["password"];

    // Check if User ID already exists
    $check = "SELECT * FROM user_table WHERE user_id='$user_id'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {

        echo "<h3 style='color:red;'>User ID already exists!</h3>";

    } else {

        // Insert into user_table
        $sql1 = "INSERT INTO user_table
                (user_id, user_name, password, role)
                VALUES
                ('$user_id','$username','$password','teacher')";

        if (mysqli_query($conn, $sql1)) {

            // Insert into teacher table
            $sql2 = "INSERT INTO teacher
                    (teacher_id, teacher_name, user_id, initial, email, designation, dept_id)

                    VALUES

                    ('$teacher_id',
                     '$teacher_name',
                     '$user_id',
                     '$initial',
                     '$email',
                     '$designation',
                     '$dept_id')";

            if (mysqli_query($conn, $sql2)) {

                echo "<h3 style='color:green;'>Teacher Added Successfully!</h3>";

            } else {

                echo "Teacher Table Error : " . mysqli_error($conn);

            }

        } else {

            echo "User Table Error : " . mysqli_error($conn);

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Teacher</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="form-container">

    <h2>Add New Teacher</h2>

    <form method="POST">

        <div class="form-row">
            <label>Teacher ID</label>
            <input type="number" name="teacher_id" required>
        </div>


        <div class="form-row">
            <label>User ID</label>
            <input type="number" name="user_id" required>
        </div>


        <div class="form-row">
            <label>Teacher Name</label>
            <input type="text" name="teacher_name" required>
        </div>


        <div class="form-row">
            <label>Initial</label>
            <input type="text" name="initial" required>
        </div>


        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>


        <div class="form-row">
            <label>Designation</label>
            <input type="text" name="designation" required>
        </div>


        <div class="form-row">
            <label>Department ID</label>
            <input type="text" name="dept_id" required>
        </div>


        <h3>Login Information</h3>


        <div class="form-row">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>


        <div class="form-row">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>


        <button type="submit" class="btn">
            Add Teacher
        </button>

    </form>


    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>