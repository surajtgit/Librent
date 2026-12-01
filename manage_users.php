<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// --- Authorization Check: Only Admins can access ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    setFlashMessage('error', 'Access denied. Only administrators can manage users.');
    redirect('login.php');
}

$baseUrl = getBaseUrl();
$users = [];

try {
    $stmt = $pdo->prepare("SELECT user_id, username, email, signup_date FROM Users WHERE role = :user_type ORDER BY user_id DESC");
    $stmt->execute(['user_type' => 'Student']); 
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Fetch users error: " . $e->getMessage());
    setFlashMessage('error', 'Database Query Failed.');
}

// --- Handle DELETE User Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_user') {
    $user_id_to_delete = (int)($_POST['user_id_to_delete'] ?? 0);

    if ($user_id_to_delete > 0) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM Rentals WHERE user_id = :user_id AND return_date IS NULL");
            $stmt->execute(['user_id' => $user_id_to_delete]);
            if ($stmt->fetchColumn() > 0) {
                setFlashMessage('error', 'Cannot delete user with active rentals.');
                $pdo->rollBack();
                redirect('manage_users.php');
            }
            $stmt = $pdo->prepare("DELETE FROM Users WHERE user_id = :user_id");
            $stmt->execute(['user_id' => $user_id_to_delete]);
            $pdo->commit();
            setFlashMessage('success', 'User deleted successfully.');
        } catch (PDOException $e) {
            $pdo->rollBack();
            setFlashMessage('error', 'Failed to delete user.');
        }
    }
    redirect('manage_users.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Librent Admin</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(120deg, #a8dadc, #457b9d, #1d3557);
        background-size: 400% 400%;
        animation: bgShift 10s ease infinite;
        color: #1d3557;
        margin: 0;
        overflow-x: hidden;
    }

    @keyframes bgShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .container {
        max-width: 1000px;
        margin: 50px auto;
        background: rgba(255, 255, 255, 0.9);
        padding: 40px;
        border-radius: 16px;
        box-shadow: 0 4px 25px rgba(0,0,0,0.1);
        position: relative;
        z-index: 2;
        animation: popUp 1.2s ease;
    }

    @keyframes popUp {
        from { opacity: 0; transform: scale(0.8); }
        to { opacity: 1; transform: scale(1); }
    }

    h2 {
        text-align: center;
        color: #000;
        font-size: 28px;
        margin-bottom: 20px;
    }

    h3 {
        color: #1d3557;
        margin-bottom: 10px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th, td {
        padding: 10px 15px;
        border-bottom: 1px solid #a8dadc;
        text-align: left;
    }

    th {
        background: #a8dadc;
        color: #1d3557;
        text-transform: uppercase;
    }

    tr:hover {
        background: #f1faee;
    }

    .btn-delete {
        background: #e63946;
        border: none;
        padding: 6px 14px;
        color: white;
        border-radius: 25px;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn-delete:hover {
        background: #b71c1c;
        transform: scale(1.1);
    }

    .delete-form {
        margin-top: 40px;
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        animation: popUp 1.5s ease;
    }

    label {
        font-weight: bold;
        color: #1d3557;
    }

    input[type="number"] {
        width: 80%;
        padding: 10px;
        border: 1px solid #a8dadc;
        border-radius: 25px;
        margin-top: 10px;
    }

    .btn-submit {
        background: #e63946;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: #b71c1c;
        transform: scale(1.1);
    }

    /* Floating Images */
    .float {
        position: absolute;
        z-index: 1;
        opacity: 0.7;
        animation: floatMove 8s ease-in-out infinite;
    }

    @keyframes floatMove {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .book1 { top: 40px; left: 80px; width: 80px; animation-delay: 1s; }
    .book2 { bottom: 80px; right: 100px; width: 90px; animation-delay: 2s; }
    .pen { top: 150px; right: 80px; width: 70px; animation-delay: 3s; }
    .paper { bottom: 60px; left: 100px; width: 100px; animation-delay: 4s; }
    .eraser { top: 250px; left: 200px; width: 60px; animation-delay: 5s; }
</style>
</head>
<body>
    <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" class="float book1">
    <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" class="float book2">
    <img src="https://cdn-icons-png.flaticon.com/512/29/29303.png" class="float pen">
    <img src="https://cdn-icons-png.flaticon.com/512/29/29301.png" class="float paper">
    <img src="https://cdn-icons-png.flaticon.com/512/1822/1822899.png" class="float eraser">

    <div class="container">
        <h2><b> User Management Panel</b></h2>
        <div style="text-align:left;margin-bottom:20px;">
            <a href="<?php echo $baseUrl; ?>admin_dashboard.php" style="color:#457b9d; font-weight:bold;">&laquo; Back to Admin Dashboard</a>
        </div>

        <?php displayFlashMessage(); ?>

        <section>
            <h3><b>Registered Student Users</b></h3>
            <?php if (empty($users)): ?>
                <p>No student users registered.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Reg. Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo date('Y-m-d', strtotime($user['signup_date'])); ?></td>
                                <td>
                                    <form method="POST" onsubmit="return confirm('Delete user ID <?php echo $user['user_id']; ?>?');">
                                        <input type="hidden" name="action" value="delete_user">
                                        <input type="hidden" name="user_id_to_delete" value="<?php echo $user['user_id']; ?>">
                                        <button type="submit" class="btn-delete">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>

        <section class="delete-form">
            <h3><b>Delete User by ID<b></h3>
            <p style="color:#e63946;font-weight:bold;">Ensure the user has no active rentals before deleting.</p>
            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user ID?');">
                <input type="hidden" name="action" value="delete_user">
                <label for="user_id_to_delete">User ID:</label><br>
                <input type="number" id="user_id_to_delete" name="user_id_to_delete" placeholder="Enter User ID" required><br>
                <button type="submit" class="btn-submit">Permanently Delete User</button>
            </form>
        </section>
    </div>
</body>
</html>
