
<?php
session_start();
require_once "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $roll = trim($_POST["roll_no"] ?? "");
    $password = $_POST["password"] ?? "";

    $sql = "SELECT * FROM students WHERE roll_no = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $roll);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $student = $result->fetch_assoc();

        if (password_verify($password, $student["password"])) {

            $_SESSION["student"] = [
                "roll" => $student["roll_no"],
                "name" => $student["name"],
                "email" => $student["email"],
                "branch" => $student["branch"],
                "semester" => $student["semester"]
            ];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "Student account not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Login - GCET Jammu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">
    <h2>Student Login</h2>

    <form method="POST" action="login.php">

        <input type="text" name="roll_no"
               placeholder="Enter Roll Number" required>

        <input type="password" name="password"
               placeholder="Enter Password" required>

        <button type="submit">Login</button>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($error); ?>
    </p>
</div>

</body>
</html>
