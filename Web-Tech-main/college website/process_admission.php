
<?php

include 'db.php';


$name = trim($_POST['student_name'] ?? '');
$roll = trim($_POST['roll_number'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$course = trim($_POST['course'] ?? '');
$gender = trim($_POST['gender'] ?? '');


if (
    $name == '' || $roll == '' ||
    $email == '' || $mobile == '' ||
    $course == '' || $gender == ''
) {
    die("Error: All fields are required.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Error: Invalid email address.");
}


if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    die("Error: Enter a valid 10-digit mobile number.");
}


$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$roll = htmlspecialchars($roll, ENT_QUOTES, 'UTF-8');


$sql = "INSERT INTO admissions
(student_name, roll_number, email, mobile, course, gender)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database query preparation failed.");
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $name,
    $roll,
    $email,
    $mobile,
    $course,
    $gender
);

if (mysqli_stmt_execute($stmt)) {
    echo "<h2>Admission Submitted Successfully!</h2>";
    echo "Student Name: " . htmlspecialchars($name) . "<br>";
    echo "Roll Number: " . htmlspecialchars($roll) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Mobile: " . htmlspecialchars($mobile) . "<br>";
    echo "Course: " . htmlspecialchars($course) . "<br>";
    echo "Gender: " . htmlspecialchars($gender);
} else {
    echo "Error: Unable to save admission record.";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>