<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION["role"] != "student") {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Student Dashboard</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<div class="dashboard-container">

    <div class="dashboard-header">

        <h1>
            Welcome, <?php echo $_SESSION["username"]; ?>
        </h1>

        <h2>Student Dashboard</h2>

    </div>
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

    <!-- Courses -->

    <div class="dashboard-section">

        <h3>My Courses</h3>

        <ul>

            <li>
                <a href="my_courses.php">
                    View My Courses
                </a>
            </li>

        </ul>

    </div>


    <!-- Exams -->

    <div class="dashboard-section">

        <h3>My Exams</h3>

        <ul>

            <li>
                <a href="view_exams.php">
                    View Exams
                </a>
            </li>

        </ul>

    </div>


    <!-- Questions -->

    <div class="dashboard-section">

        <h3>Question Bank</h3>

        <ul>

            <li>
                <a href="view_question.php">
                    View Questions
                </a>
            </li>

        </ul>

    </div>


    <!-- Results -->

    <div class="dashboard-section">

        <h3>My Results</h3>

        <ul>

            <li>
                <a href="my_results.php">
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