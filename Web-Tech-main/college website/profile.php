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
    <title>Student Profile - GCET Jammu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="dashboard-header">
    <h2>GCET Jammu</h2>
    <a href="logout.php" style="color:white;">Logout</a>
</header>

<div class="dashboard-container">

    <aside class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>
        <a href="courses.html">Courses</a>
        <a href="results.html">Results</a>
        <a href="notice.html">Notices</a>
    </aside>

    <main class="dashboard-main">
        <h2>My Profile</h2>

        <div class="personal-info">
            <p><b>Name:</b> <?php echo htmlspecialchars($student["name"]); ?></p>
            <p><b>Roll Number:</b> <?php echo htmlspecialchars($student["roll"]); ?></p>
            <p><b>Email:</b> <?php echo htmlspecialchars($student["email"] ?: "Not Provided"); ?></p>
            <p><b>Branch:</b> <?php echo htmlspecialchars($student["branch"]); ?></p>
            <p><b>Semester:</b> <?php echo htmlspecialchars($student["semester"]); ?></p>
        </div>
    </main>

</div>

</body>
</html>