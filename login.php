
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "Lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$error = "";

if (isset($_POST['login'])) {

    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $matric);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['matric'] = $user['matric'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("Location: display.php");
        exit();

    } else {
        $error = "Invalid username or password, try login again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<form method="POST" action="">

    <h2>User Login</h2>

    <label>Matric:</label>
    <input type="text" name="matric" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <input type="submit" name="login" value="Login">

    <?php
    if ($error != "") {
        echo "<p class='error'>$error</p>";
    }
    ?>

    <p>
        Don't have an account?
        <a href="register.php">Register here</a>
    </p>

</form>

</body>
</html>
