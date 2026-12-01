<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

if (isset($_SESSION['user_id'])) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        setFlashMessage('error', 'Username and password are required.');
        redirect('login.php');
    } else {
        try {
            $stmt = $pdo->prepare("SELECT user_id, username, password_hash, role FROM Users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            $user = $stmt->fetch();

            if ($user && verifyPassword($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                setFlashMessage('success', 'Login successful!');
                if ($user['role'] === 'Admin') {
                    redirect('admin_dashboard.php');
                } else {
                    redirect('student_dashboard.php');
                }
            } else {
                setFlashMessage('error', 'Invalid username or password.');
                redirect('login.php');
            }

        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            setFlashMessage('error', 'An error occurred during login. Please try again.');
            redirect('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librent - Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        @keyframes moveGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        body {
    font-family: Arial, sans-serif;
    background: linear-gradient(-45deg, #ff9a9e, #fad0c4, #a1c4fd, #c2e9fb);
    background-size: 400% 400%;
    animation: gradientBG 12s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
}
@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 380px;
            text-align: center;
            z-index: 2;
            animation: fadeIn 1s ease-in-out;
        }

        h2 {
            color: #333;
            margin-bottom: 25px;
            letter-spacing: 0.5px;
        }

        .form-group { margin-bottom: 20px; text-align: left; }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: #444;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: 1px solid #ccc;
            outline: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: #6E74FF;
            box-shadow: 0 0 10px rgba(85, 99, 222, 0.4);
        }

        .btn {
            width: 100%;
            background-color: #6E74FF;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .btn:hover {
            background-color: #565BDB;
            transform: scale(1.07);
            box-shadow: 0 4px 15px rgba(85, 99, 222, 0.5);
        }

        .links {
            margin-top: 18px;
            font-size: 14px;
        }

        .links a {
            color: #565BDB;
            text-decoration: none;
            font-weight: 500;
        }

        .links a:hover { text-decoration: underline; }

        .message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
            text-align: center;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Floating Icons */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .float-icon {
            position: absolute;
            width: 60px;
            opacity: 0.35;
            animation: float 6s infinite ease-in-out;
            z-index: 1;
        }

        .float-icon img { width: 100%; height: 100%; object-fit: contain; }

        .icon1 { top: 10%; left: 8%; animation-delay: 0s; }
        .icon2 { top: 20%; right: 10%; animation-delay: 2s; }
        .icon3 { bottom: 15%; left: 12%; animation-delay: 4s; }
        .icon4 { bottom: 8%; right: 12%; animation-delay: 1s; }
        .icon5 { top: 30%; left: 45%; animation-delay: 3s; }
        .icon6 { bottom: 30%; right: 35%; animation-delay: 5s; }
        .icon7 { top: 50%; left: 15%; animation-delay: 1.5s; }
        .icon8 { top: 60%; right: 20%; animation-delay: 2.5s; }
        .icon9 { bottom: 10%; left: 40%; animation-delay: 4.5s; }
        .icon10 { top: 5%; right: 40%; animation-delay: 0.5s; }

    </style>
</head>
<body>
    <!-- Floating icons -->
    <div class="float-icon icon1"><img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" alt="pen"></div>
    <div class="float-icon icon2"><img src="https://cdn-icons-png.flaticon.com/512/3062/3062634.png" alt="lamp"></div>
    <div class="float-icon icon3"><img src="https://cdn-icons-png.flaticon.com/512/616/616408.png" alt="plant"></div>
    <div class="float-icon icon4"><img src="https://cdn-icons-png.flaticon.com/512/414/414927.png" alt="cloud"></div>
    <div class="float-icon icon5"><img src="https://cdn-icons-png.flaticon.com/512/1048/1048947.png" alt="open book"></div>
    <div class="float-icon icon6"><img src="https://cdn-icons-png.flaticon.com/512/2921/2921222.png" alt="notebook"></div>
    <div class="float-icon icon7"><img src="https://cdn-icons-png.flaticon.com/512/2921/2921228.png" alt="pencil"></div>
    <div class="float-icon icon8"><img src="https://cdn-icons-png.flaticon.com/512/2921/2921231.png" alt="eraser"></div>
    <div class="float-icon icon9"><img src="https://cdn-icons-png.flaticon.com/512/2921/2921234.png" alt="ruler"></div>
    <div class="float-icon icon10"><img src="https://cdn-icons-png.flaticon.com/512/2921/2921241.png" alt="magnifier"></div>

    <div class="container">
        <h2>Login to Librent</h2>
        <?php displayFlashMessage(); ?>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <div class="links">
            Don't have an account? <a href="signup.php">Sign Up here</a>
        </div>
    </div>
</body>
</html>
