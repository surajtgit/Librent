<?php
require_once __DIR__ . '/includes/db_connect.php';
require_once __DIR__ . '/includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    setFlashMessage('error', 'You must log in to access this page.');
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

try {
    $stmt = $pdo->prepare("SELECT username, email FROM Users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
    if (!$user_data) {
        setFlashMessage('error', 'User data could not be loaded.');
        redirect('student_dashboard.php');
    }
} catch (PDOException $e) {
    error_log("Profile load error: " . $e->getMessage());
    setFlashMessage('error', 'Failed to load profile data.');
    redirect('student_dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_username = trim($_POST['username']);
    $new_email = trim($_POST['email']);

    if (empty($new_username) || empty($new_email)) {
        setFlashMessage('error', 'Username and Email are required.');
        redirect('edit_profile.php');
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        setFlashMessage('error', 'Invalid email format.');
        redirect('edit_profile.php');
    } else {
        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM Users WHERE (username = ? OR email = ?) AND user_id != ?");
            $stmt->execute([$new_username, $new_email, $user_id]);
            if ($stmt->fetchColumn() > 0) {
                setFlashMessage('error', 'The new username or email is already in use.');
            } else {
                $stmt = $pdo->prepare("UPDATE Users SET username = ?, email = ? WHERE user_id = ?");
                $stmt->execute([$new_username, $new_email, $user_id]);
                if ($_SESSION['username'] !== $new_username) {
                    $_SESSION['username'] = $new_username;
                }
                setFlashMessage('success', 'Profile details updated successfully!');
            }
        } catch (PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            setFlashMessage('error', 'A database error occurred during profile update.');
        }
    }
    redirect('edit_profile.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        setFlashMessage('error', 'All password fields are required.');
    } elseif ($new_password !== $confirm_password) {
        setFlashMessage('error', 'New passwords do not match.');
    } elseif (strlen($new_password) < 6) {
        setFlashMessage('error', 'New password must be at least 6 characters long.');
    } else {
        try {
            $stmt = $pdo->prepare("SELECT password_hash FROM Users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();

            if ($user && verifyPassword($current_password, $user['password_hash'])) {
                $hashed_password = hashPassword($new_password);
                $stmt = $pdo->prepare("UPDATE Users SET password_hash = ? WHERE user_id = ?");
                $stmt->execute([$hashed_password, $user_id]);
                setFlashMessage('success', 'Password updated successfully!');
            } else {
                setFlashMessage('error', 'Current password is incorrect.');
            }
        } catch (PDOException $e) {
            error_log("Password update error: " . $e->getMessage());
            setFlashMessage('error', 'A database error occurred during password update.');
        }
    }
    redirect('edit_profile.php');
}

$current_username = htmlspecialchars($_SESSION['username']);
$current_email = htmlspecialchars($user_data['email']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile - Librent</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body {
    background: linear-gradient(-45deg, #89f7fe, #66a6ff, #fbc2eb, #a6c1ee);
    background-size: 400% 400%;
    animation: gradientMove 10s ease infinite;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
@keyframes gradientMove {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

.container {
    width: 90%;
    max-width: 1200px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(20px);
    border-radius: 25px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
}

h2 {
    color: #1d3557;
    margin-bottom: 5px;
    font-size: 30px;
}

.user-id {
    font-size: 18px;
    color: #1d3557;
    margin-bottom: 20px;
    font-weight: 500;
}

.forms-container {
    display: flex;
    justify-content: center;
    align-items: stretch;
    gap: 30px;
    flex-wrap: wrap;
}

.profile-section {
    flex: 1;
    min-width: 400px;
    background: rgba(255, 255, 255, 0.8);
    border: 2px solid #457b9d;
    border-radius: 20px;
    padding: 25px 35px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    text-align: left;
    transition: 0.3s ease;
}
.profile-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.profile-section h3 {
    color: #1d3557;
    font-size: 1.2em;
    margin-bottom: 20px;
    text-transform: uppercase;
    border-left: 5px solid #457b9d;
    padding-left: 10px;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px;
    border: 1px solid #bbb;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
    background-color: rgba(255,255,255,0.9);
}
input:focus {
    border-color: #1d3557;
    outline: none;
    box-shadow: 0 0 8px rgba(69,123,157,0.4);
}

.btn {
    display: inline-block;
    width: 100%;
    background-color: #457b9d;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 50px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}
.btn:hover {
    background-color: #1d3557;
    transform: scale(1.03);
}

.links {
    margin-top: 30px;
}

.links a {
    text-decoration: none;
    color: #1d3557;
    font-weight: bold;
}
.links a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
    <h2>Edit Your Profile</h2>
    <div class="user-id">ID = <?php echo htmlspecialchars($user_id); ?></div>
    <?php displayFlashMessage(); ?>

    <div class="forms-container">
        <div class="profile-section">
            <h3>Update Username & Email</h3>
            <form action="edit_profile.php" method="POST">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?php echo $current_username; ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $current_email; ?>" required>

                <button type="submit" name="update_profile" class="btn">Save Profile Details</button>
            </form>
        </div>

        <div class="profile-section">
            <h3>Change Password</h3>
            <form action="edit_profile.php" method="POST">
                <label for="current_password">Current Password:</label>
                <input type="password" id="current_password" name="current_password" required>

                <label for="new_password">New Password:</label>
                <input type="password" id="new_password" name="new_password" required>

                <label for="confirm_password">Confirm New Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <button type="submit" name="update_password" class="btn">Change Password</button>
            </form>
        </div>
    </div>

    <div class="links">
        <a href="student_dashboard.php">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
