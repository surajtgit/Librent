<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($role)) {
        setFlashMessage('error', 'All fields are required.');
        redirect('signup.php');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlashMessage('error', 'Invalid email format.');
        redirect('signup.php');
    } elseif ($password !== $confirm_password) {
        setFlashMessage('error', 'Passwords do not match.');
        redirect('signup.php');
    } elseif (strlen($password) < 6) {
        setFlashMessage('error', 'Password must be at least 6 characters long.');
        redirect('signup.php');
    } else {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM Users WHERE username = :username OR email = :email");
            $stmt->execute(['username' => $username, 'email' => $email]);
            if ($stmt->fetchColumn() > 0) {
                setFlashMessage('error', 'Username or email already exists.');
                redirect('signup.php');
            }

            $hashed_password = hashPassword($password);
            $stmt = $pdo->prepare("INSERT INTO Users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)");
            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'password_hash' => $hashed_password,
                'role' => $role
            ]);

            setFlashMessage('success', 'Registration successful! You can now log in.');
            redirect('login.php');
        } catch (PDOException $e) {
            error_log("Signup error: " . $e->getMessage());
            setFlashMessage('error', 'An error occurred during registration. Please try again.');
            redirect('signup.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Librent - Sign Up</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body {
    background: linear-gradient(-45deg, #ffecd2, #fcb69f, #a1c4fd, #c2e9fb);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    overflow: hidden;
}
@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* Floating animation */
@keyframes float {
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-20px);}
}
.float-img{
    position:absolute;
    width:60px;
    opacity:0.6;
    z-index:1;
    animation:float 6s ease-in-out infinite;
}

.container{
    position:relative;
    z-index:5;
    background:#fff;
    padding:40px 35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    width:360px;
    text-align:center;
    animation:fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
    from{opacity:0;transform:scale(0.9);}
    to{opacity:1;transform:scale(1);}
}
h2{
    color:#000;
    margin-bottom:20px;
}
.form-group{
    margin-bottom:15px;
    text-align:left;
}
label{
    display:block;
    margin-bottom:5px;
    font-weight:500;
    color:#333;
}
input[type="text"],input[type="email"],input[type="password"],select{
    width:100%;
    padding:12px;
    border-radius:25px;
    border:1px solid #ccc;
    outline:none;
    font-size:14px;
    transition:all 0.3s ease;
}
input:focus,select:focus{
    border-color:#6E74FF;
    box-shadow:0 0 10px rgba(85,99,222,0.4);
}
.btn{
    width:100%;
    background-color:#6E74FF;
    color:#fff;
    padding:12px;
    border:none;
    border-radius:30px;
    font-size:16px;
    cursor:pointer;
    font-weight:bold;
    transition:all 0.3s ease;
}
.btn:hover{
    background-color:#565BDB;
    transform:scale(1.07);
    box-shadow:0 4px 15px rgba(85,99,222,0.5);
}
.links{
    margin-top:15px;
    font-size:14px;
}
.links a{
    color:#565BDB;
    text-decoration:none;
}
.links a:hover{
    text-decoration:underline;
}
.message{
    margin-bottom:10px;
    padding:10px;
    border-radius:8px;
    font-weight:bold;
    text-align:center;
}
.message.success{
    background-color:#d4edda;
    color:#155724;
    border:1px solid #c3e6cb;
}
.message.error{
    background-color:#f8d7da;
    color:#721c24;
    border:1px solid #f5c6cb;
}
</style>
</head>
<body>
<!-- Floating Images -->
<img src="https://cdn-icons-png.flaticon.com/512/1048/1048947.png" class="float-img" style="top:10%; left:5%; animation-delay:0s;">
<img src="https://cdn-icons-png.flaticon.com/512/2921/2921228.png" class="float-img" style="top:15%; right:10%; animation-delay:1s;">
<img src="https://cdn-icons-png.flaticon.com/512/2921/2921231.png" class="float-img" style="bottom:15%; left:15%; animation-delay:2s;">
<img src="https://cdn-icons-png.flaticon.com/512/2921/2921234.png" class="float-img" style="bottom:20%; right:20%; animation-delay:3s;">
<img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" class="float-img" style="top:50%; left:40%; animation-delay:4s;">
<img src="https://cdn-icons-png.flaticon.com/512/2921/2921241.png" class="float-img" style="top:30%; right:35%; animation-delay:5s;">

<div class="container">
    <h2>Sign Up for Librent</h2>
    <?php displayFlashMessage(); ?>
    <form action="signup.php" method="POST">
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <div class="form-group">
            <label for="role">Register as:</label>
            <select id="role" name="role" required>
                <option value="Student">Student</option>
                <option value="Admin">Admin</option>
            </select>
        </div>
        <button type="submit" class="btn">Sign Up</button>
    </form>
    <div class="links">
        Already have an account? <a href="login.php">Log In here</a>
    </div>
</div>
</body>
</html>
