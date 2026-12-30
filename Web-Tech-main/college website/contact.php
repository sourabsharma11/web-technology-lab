
<?php
require_once "db.php";

$messageStatus = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["fullname"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name && $email && $subject && $message &&
        filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $sql = "INSERT INTO contact_messages
                (fullname, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $subject, $message);

        if ($stmt->execute()) {
            $messageStatus = "Your message has been sent successfully!";
        } else {
            $messageStatus = "Unable to send your message.";
        }

        $stmt->close();
    } else {
        $messageStatus = "Please fill all fields with a valid email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - GCET Jammu</title>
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
   <a href="admission.html">Admission</a>
    <a href="contact.php">Contact</a>
    <a href="studentlogin.html">Student Login</a>
</nav>

<div class="main-content">
    <h2 class="page-title">Contact Us</h2>

    <form class="contact-container" method="POST" action="contact.php">

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="fullname" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Subject</label>
            <input type="text" name="subject" required>
        </div>

        <div class="form-group">
            <label>Message</label>
            <textarea name="message" rows="5" required></textarea>
        </div>

        <button type="submit" class="submit-btn">Send Message</button>

    </form>

    <p style="text-align:center; color:green;">
        <?php echo htmlspecialchars($messageStatus); ?>
    </p>
</div>

</body>
</html>
