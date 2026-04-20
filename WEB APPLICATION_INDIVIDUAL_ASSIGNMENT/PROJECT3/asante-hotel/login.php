<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$conn = new mysqli("localhost", "root", "", "asante_hotel");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // If you want to use password_hash, replace this check with password_verify
        if ($user['password'] === $password) {
            $_SESSION['user'] = $username;
            header("Location: index.php");
            exit();
        } else {
            echo "<div style='color:red;text-align:center;'>Incorrect password!</div>";
        }
    } else {
        echo "<div style='color:red;text-align:center;'>User not found!</div>";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Asante Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="order-container">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
?>