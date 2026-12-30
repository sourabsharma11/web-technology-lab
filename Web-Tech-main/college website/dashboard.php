
<?php
session_start();

if (!isset($_SESSION["student"])) {
    header("Location: login.php");
    exit();
}

$student = $_SESSION["student"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - GCET Jammu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="dashboard-header">
    <div class="dashboard-logo">
        <h2>GCET Jammu</h2>
    </div>

    <div class="student-top">
        <span>
            Welcome, <?php echo htmlspecialchars($student["name"]); ?>
        </span>
        <a href="logout.php" style="color:white;">Logout</a>
    </div>
</header>

<div class="dashboard-container">

    <aside class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="courses.html">Courses</a>
        <a href="results.html">Results</a>
        <a href="notice.html">Notices</a>
        <a href="logout.php">Logout</a>
    </aside>

    <main class="dashboard-main">

        <h2>Student Dashboard</h2>
        <p>Welcome to GCET Jammu Student Portal.</p>

        <div class="personal-info">
            <h3>Personal Information</h3>

            <p><b>Name:</b>
                <?php echo htmlspecialchars($student["name"]); ?>
            </p>

            <p><b>Roll Number:</b>
                <?php echo htmlspecialchars($student["roll"]); ?>
            </p>

            <p><b>Email:</b>
                <?php echo htmlspecialchars($student["email"] ?: "Not Provided"); ?>
            </p>

            <p><b>Branch:</b>
                <?php echo htmlspecialchars($student["branch"]); ?>
            </p>

            <p><b>Semester:</b>
                <?php echo htmlspecialchars($student["semester"]); ?>
            </p>
        </div>

    </main>
</div>

</body>
</html>
