<?php
// Start the session to check if user is already logged in
session_start();
 
// If user is already logged in, redirect them straight to the gallery
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Image Gallery App</title>
</head>
<body>
    <h2>Image Gallery App</h2>
 
    <!-- Links to register a new account or login to existing one -->
    <a href="register.php">Register</a><br><br>
    <a href="login.php">Login</a>
</body>
</html>
 
