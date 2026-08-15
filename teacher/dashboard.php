<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "teacher") {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Teacher Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="dashboard-container">

    <!-- Header -->

    <div class="dashboard-header">

        <h1>
            Welcome, <?php echo $_SESSION["username"]; ?>
        </h1>

        <h2>Teacher Dashboard</h2>

    </div>


    <!-- My Profile -->

    <div class="dashboard-section">

        <h3>My Profile</h3>

        <ul>

            <li>
                <a href="my_profile.php">
                    View My Profile
                </a>
            </li>

        </ul>

    </div>


    <!-- Student Management -->

    <div class="dashboard-section">

        <h3>Student Management</h3>

        <ul>

            <li>
                <a href="view_students.php">
                    View Students
                </a>
            </li>

            <li>
                <a href="search_student.php">
                    Search Student by ID
                </a>
            </li>

        </ul>

    </div>


    <!-- Course Information -->

    <div class="dashboard-section">

        <h3>Course Information</h3>

        <ul>

            <li>
                <a href="view_courses.php">
                    View My Courses
                </a>
            </li>

            <li>
                <a href="view_departments.php">
                    View Departments
                </a>
            </li>

        </ul>

    </div>


    <!-- Question Management -->

    <div class="dashboard-section">

        <h3>Question Management</h3>

        <ul>

            <li>
                <a href="add_question.php">
                    Add Question
                </a>
            </li>

            <li>
                <a href="view_question.php">
                    My Questions
                </a>
            </li>

        </ul>

    </div>


    <!-- Exam Management -->

    <div class="dashboard-section">

        <h3>Exam Management</h3>

        <ul>

            <li>
                <a href="add_exam.php">
                    Add Exam
                </a>
            </li>

            <li>
                <a href="view_exam.php">
                    My Exams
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