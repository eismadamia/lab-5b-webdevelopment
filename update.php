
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

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET name = ?, role = ? WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "sss", $name, $role, $matric);
    mysqli_stmt_execute($stmt);

    header("Location: display.php");
    exit();
}

$sql = "SELECT * FROM users WHERE matric = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $matric);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Update User</h2>

<form method="POST">

    Matric:
    <input type="text"
           value="<?php echo htmlspecialchars($user['matric']); ?>"
           readonly>
    <br>

    Name:
    <input type="text"
           name="name"
           value="<?php echo htmlspecialchars($user['name']); ?>"
           required>
    <br>

    Access Level:
    <input type="text"
           name="role"
           value="<?php echo htmlspecialchars($user['role']); ?>"
           required>
    <br>

    <input type="submit" name="update" value="Update">

    <a href="display.php">Cancel</a>

</form>

</body>
</html>

<?php
mysqli_close($conn);
?>
