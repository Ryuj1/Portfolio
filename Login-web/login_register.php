<?php
session_start();
require_once 'config.php';

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check if email exists
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // Verify hashed password
        if (password_verify($password, $user['password'])) {

            $_SESSION['name']  = $user['name'];
            $_SESSION['email'] = $user['email'];

            // Check role
            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    // If email not found OR password incorrect
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: Signup.php");
    exit();
}
?>

<?php
session_start();
require_once 'config.php';

/* -------------------- LOGIN LOGIC -------------------- */
if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['name']  = $user['name'];
            $_SESSION['email'] = $user['email'];

            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: Signup.php");
    exit();
}

/* -------------------- REGISTER LOGIC -------------------- */
if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form']    = 'register';

        header("Location: Signup.php");
        exit();
    }

    // Insert new user
    $conn->query("INSERT INTO users (name, email, password, role) 
                  VALUES ('$username', '$email', '$password', 'user')");

    $_SESSION['success'] = "Account created successfully! Please log in.";
    $_SESSION['active_form'] = 'login';
    header("Location: Signup.php");
    exit();
}
?>

