

<?php
require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["fullname"] ?? "");
    $dob = $_POST["dob"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $course = $_POST["course"] ?? "";
    $address = trim($_POST["address"] ?? "");
    $gender = $_POST["gender"] ?? "";

    if (
        $name && $dob && $email && $mobile &&
        $course && $address && $gender
    ) {
        $sql = "INSERT INTO admissions
        (fullname, dob, email, mobile, course, address, gender)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssss",
            $name, $dob, $email, $mobile,
            $course, $address, $gender
        );

        if ($stmt->execute()) {
            $message = "Admission form submitted successfully!";
        } else {
            $message = "Error submitting admission form.";
        }

        $stmt->close();
    } else {
        $message = "Please fill all the required fields.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GCET Jammu - Admission</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="college-header">
    <img src="college.jpg" alt="GCET Jammu Logo" class="logo">
    <div class="title-container">
        <h1>Govt. College of Engineering and Technology, Jammu</h1>
        <p>(Autonomous College)</p>
    </div>
</header>

<nav class="navbar">
    <a href="index.html">Home</a>
    <a href="about.html">About</a>
    <a href="faculty.html">Faculty</a>
    <a href="gallery.html">Gallery</a>
    <a href="admission.php">Admission</a>
    <a href="contact.html">Contact</a>
    <a href="studentlogin.html">Student Login</a>
</nav>

<div class="main-content">
    <h2 class="page-title">Admission Form</h2>

    <form class="form-container" method="POST" action="admission.php">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" required>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Mobile Number</label>
            <input type="tel" name="mobile" pattern="[0-9]{10}" required>
        </div>

        <div class="form-group">
            <label>Course</label>
            <select name="course" required>
                <option value="">Select Course</option>
                <option value="CSE">Computer Science Engineering</option>
                <option value="Civil">Civil Engineering</option>
                <option value="Mechanical">Mechanical Engineering</option>
                <option value="Electrical">Electrical Engineering</option>
            </select>
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address" required></textarea>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <input type="radio" name="gender" value="Male" required> Male
            <input type="radio" name="gender" value="Female"> Female
            <input type="radio" name="gender" value="Other"> Other
        </div>

        <div class="form-actions">
            <button type="submit" class="submit-btn">Submit</button>
            <button type="reset" class="reset-btn">Reset</button>
        </div>

    </form>

    <p style="text-align:center; color:green;">
        <?php echo $message; ?>
    </p>
</div>

</body>
</html>
