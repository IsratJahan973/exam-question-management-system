<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "admin") {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="dashboard-container">

    <div class="dashboard-header">

        <h1>Welcome, <?php echo $_SESSION["username"]; ?></h1>

        <h2>Admin Dashboard</h2>

    </div>


    <!-- Teacher Management -->

    <div class="dashboard-section">

        <h3>Teacher Management</h3>

        <ul>

            <li>
                <a href="view_teacher.php">
                    View Teachers
                </a>
            </li>

            <li>
                <a href="add_teacher.php">
                    Add Teacher
                </a>
            </li>

            <li>
                <a href="search_teacher.php">
                    Search Teacher by ID
                </a>
            </li>

        </ul>

    </div>


    <!-- Student Management -->

    <div class="dashboard-section">

        <h3>Student Management</h3>

        <ul>

            <li>
                <a href="view_student.php">
                    View Students
                </a>
            </li>

            <li>
                <a href="add_student.php">
                    Add Student
                </a>
            </li>

            <li>
                <a href="search_student.php">
                    Search Student by ID
                </a>
            </li>

        </ul>

    </div>


    <!-- Course Management -->
     <div class="dashboard-section">

    <h3>Department Management</h3>

    <ul>

        <li>
            <a href="view_department.php">
                View Departments
            </a>
        </li>

    </ul>

</div>

    <div class="dashboard-section">

        <h3>Course Management</h3>

        <ul>

            <li>
                <a href="view_course.php">
                    View Courses
                </a>
            </li>

            <li>
                <a href="add_course.php">
                    Add Course
                </a>
            </li>

            <li>
                <a href="assign_course.php">
                    Assign Course
                </a>
            </li>

        </ul>

    </div>


    <!-- Question Management -->

    <div class="dashboard-section">

        <h3>Question Management</h3>

        <ul>

            <li>
                <a href="view_question.php">
                    View Questions
                </a>
            </li>

        </ul>

    </div>


    <!-- Exam Management -->

    <div class="dashboard-section">

        <h3>Exam Management</h3>

        <ul>

            <li>
                <a href="view_exam.php">
                    View Exams
                </a>
            </li>

        </ul>

    </div>


    <!-- Result Management -->

    <div class="dashboard-section">

        <h3>Result Management</h3>

        <ul>

            <li>
                <a href="view_result.php">
                    View Results
                </a>
            </li>

        </ul>

    </div>


    <!-- Logout -->

    <div class="dashboard-section">

        <a href="../logout.php" class="logout-btn">
            Logout
        </a>

    </div>

</div>

</body>

</html>