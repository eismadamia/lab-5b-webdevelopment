
<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "Lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$matric = $_GET['matric'] ?? '';

if ($matric != '') {

    $sql = "DELETE FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: display.php");
        exit();
    } else {
        echo "Error deleting user.";
    }

} else {
    echo "Invalid matric.";
}

mysqli_close($conn);
?>
