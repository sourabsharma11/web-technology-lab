
<?php
require_once "db.php";

$roll = "2512054";
$name = "Sourab Sharma";
$email = "";
$branch = "CSE";
$semester = "1st";
$password = password_hash("sourab123", PASSWORD_DEFAULT);

$sql = "INSERT INTO students
(roll_no, name, email, branch, semester, password)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssss",
    $roll, $name, $email, $branch, $semester, $password
);

if ($stmt->execute()) {
    echo "Student account created successfully!";
} else {
    echo "Student account already exists or could not be created.";
}

$stmt->close();
$conn->close();
?>
