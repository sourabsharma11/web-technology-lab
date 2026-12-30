
<?php

include 'db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id']) || (int)$_GET['id'] <= 0) {
    die("Invalid student ID.");
}

$id = (int)$_GET['id'];

$sql = "DELETE FROM admissions WHERE id = ? LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Database query error.");
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) === 1) {
        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: admin_admissions.php");
        exit;
    } else {
        echo "No student record found with this ID.";
    }

} else {

    echo "Error deleting record.";

}

mysqli_stmt_close($stmt);
mysqli_close($conn);

?>

<br>
<a href="admin_admissions.php">Back to Admin Page</a>