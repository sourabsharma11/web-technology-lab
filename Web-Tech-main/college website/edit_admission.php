
<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $name = trim($_POST['student_name']);
    $roll = trim($_POST['roll_number']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $course = trim($_POST['course']);
    $gender = trim($_POST['gender']);

    $sql = "UPDATE admissions
            SET student_name=?, roll_number=?, email=?,
                mobile=?, course=?, gender=?
            WHERE id=?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssssi",
        $name, $roll, $email, $mobile, $course, $gender, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Student record updated successfully!";
    } else {
        echo "Error updating record.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

$id = $_GET['id'] ?? '';

$stmt = mysqli_prepare($conn, "SELECT * FROM admissions WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student record not found.");
}

?>

<h2>Edit Student Details</h2>

<form method="POST" action="edit_admission.php">

    <input type="hidden" name="id"
        value="<?php echo htmlspecialchars($student['id']); ?>">

    Name:
    <input type="text" name="student_name"
        value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
    <br><br>

    Roll Number:
    <input type="text" name="roll_number"
        value="<?php echo htmlspecialchars($student['roll_number']); ?>" required>
    <br><br>

    Email:
    <input type="email" name="email"
        value="<?php echo htmlspecialchars($student['email']); ?>" required>
    <br><br>

    Mobile:
    <input type="text" name="mobile"
        value="<?php echo htmlspecialchars($student['mobile']); ?>" required>
    <br><br>

    Course:
    <input type="text" name="course"
        value="<?php echo htmlspecialchars($student['course']); ?>" required>
    <br><br>

    Gender:
    <input type="text" name="gender"
        value="<?php echo htmlspecialchars($student['gender']); ?>" required>
    <br><br>

    <button type="submit">Update Record</button>

</form>