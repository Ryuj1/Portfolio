<?php
session_start();
require_once 'config.php';

// Handle registration form submission
if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['register_error'] = "All fields are required!";
        header("Location: Signup.php");
        exit();
    }

    // Escape strings to prevent SQL injection
    $username = $conn->real_escape_string($username);
    $email    = $conn->real_escape_string($email);
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $checkEmail = $conn->query("SELECT * FROM userss WHERE email='$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = "Email is already registered!";
        header("Location: Signup.php");
        exit();
    }

    // Insert new user
    $insert = $conn->query("INSERT INTO userss (username, email, password) VALUES ('$username', '$email', '$hashed_password')");

    if ($insert) {
        $_SESSION['success'] = "Registration completed! Redirecting to login...";
    } else {
        $_SESSION['register_error'] = "Database error: " . $conn->error;
    }

    header("Location: Signup.php");
    exit();
}

// Load messages
$errors = $_SESSION['register_error'] ?? '';
$success = $_SESSION['success'] ?? '';
session_unset();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Signup</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="Login.css">
<!-- Font Awesome icons -->
<script src="https://kit.fontawesome.com/6360a4103f.js" crossorigin="anonymous"></script>

<style>
.message {
    opacity: 0;
    transform: translateY(-20px);
    transition: all 0.5s ease-in-out;
    text-align: center;
    font-weight: bold;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 15px;
}
.message.show {
    opacity: 1;
    transform: translateY(0);
}
.error-message {
    background-color: #f8d7da;
    color: #721c24;
}
.success-msg {
    background-color: #d4edda;
    color: #155724;
}
</style>
</head>
<body>
<div class="wrapper" id="register-form">
    <div class="title"><span>Signup Form</span></div>

    <div id="messages">
        <?php if($errors) echo "<p id='error-msg' class='message error-message'>$errors</p>"; ?>
        <?php if($success) echo "<p id='success-msg' class='message success-msg'>$success</p>"; ?>
    </div>

    <form action="" method="post" id="SignupForm">
        <div class="row">
            <i class="fas fa-user"></i>
            <input type="text" name="username" placeholder="Create Username" required>
        </div>
        <div class="row">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email Address" required>
        </div>
        <div class="row">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Create Password" required>
        </div>
        <div class="row button">
            <input type="submit" name="register" value="Signup">
        </div>
        <div class="signup-link">Already a member? <a href="Login.html">Login now</a></div>
    </form>
</div>

<script src="Signup.js"></script>
</body>
</html>
