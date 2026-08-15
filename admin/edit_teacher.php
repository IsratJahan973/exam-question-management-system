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

/* Get teacher */
$sql = "SELECT * FROM teacher WHERE teacher_id='$teacher_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher not found!";
    exit();
}

$row = mysqli_fetch_assoc($result);

$old_user_id = $row["user_id"];


/* Form submitted */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $new_user_id = $_POST["user_id"];
    $teacher_name = $_POST["teacher_name"];
    $initial = $_POST["initial"];
    $email = $_POST["email"];
    $designation = $_POST["designation"];
    $dept_id = $_POST["dept_id"];


    /* Check if new User ID already exists */
    if ($new_user_id != $old_user_id) {

        $check = "SELECT * FROM user_table
                  WHERE user_id='$new_user_id'";

        $check_result = mysqli_query($conn, $check);

        if (mysqli_num_rows($check_result) > 0) {

            echo "<p style='color:red;'>User ID already exists!</p>";

        } else {

            /*
             Update user_table.
             ON UPDATE CASCADE will automatically
             update teacher.user_id.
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

                echo "User ID update error: "
                     . mysqli_error($conn);
            }
        }
    }


    /* Update teacher information */
    $sql2 = "UPDATE teacher SET
             teacher_name='$teacher_name',
             initial='$initial',
             email='$email',
             designation='$designation',
             dept_id='$dept_id'
             WHERE teacher_id='$teacher_id'";

    if (mysqli_query($conn, $sql2)) {

        echo "<p style='color:green;'>
              Teacher updated successfully!
              </p>";

    } else {

        echo "Teacher update error: "
             . mysqli_error($conn);
    }


    /* Get updated information */
    $sql = "SELECT * FROM teacher
            WHERE teacher_id='$teacher_id'";

    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Teacher</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<div class="form-container">

    <h2>Edit Teacher</h2>

    <form method="POST">

        <div class="form-row">
            <label>Teacher ID</label>

            <input type="text"
                   value="<?php echo $row["teacher_id"]; ?>"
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
            <label>Teacher Name</label>

            <input type="text"
                   name="teacher_name"
                   value="<?php echo $row["teacher_name"]; ?>"
                   required>
        </div>


        <div class="form-row">
            <label>Initial</label>

            <input type="text"
                   name="initial"
                   value="<?php echo $row["initial"]; ?>"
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
            <label>Designation</label>

            <input type="text"
                   name="designation"
                   value="<?php echo $row["designation"]; ?>"
                   required>
        </div>


        <div class="form-row">
            <label>Department ID</label>

            <input type="text"
                   name="dept_id"
                   value="<?php echo $row["dept_id"]; ?>"
                   required>
        </div>


        <button type="submit" class="btn">
            Update Teacher
        </button>

    </form>


    <a href="view_teacher.php" class="back-link">
        ← Back to Teachers
    </a>

</div>

</body>

</html>