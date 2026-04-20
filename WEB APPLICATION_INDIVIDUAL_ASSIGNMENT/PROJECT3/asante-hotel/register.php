<?php
// register.php
$conn = new mysqli("localhost", "root", "", "asante_hotel");
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    if ($username && $password) {
        // Check if user exists
        $check = $conn->query("SELECT * FROM users WHERE username='$username'");
        if ($check->num_rows > 0) {
            $message = "<div style='color:red'>Username already exists!</div>";
        } else {
            $conn->query("INSERT INTO users (username, password) VALUES ('$username', '$password')");
            $message = "<div style='color:green'>Account created! You can now <a href='login.php'>login</a>.</div>";
        }
    } else {
        $message = "<div style='color:red'>All fields required!</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Asante Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="order-container">
    <h2>Create Account</h2>
    <?php echo $message; ?>
    <form action="register.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>