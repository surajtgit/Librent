<?php
// FILE: rental_history.php (Student View)
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// --- Authorization Check ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Student') {
    setFlashMessage('error', 'Please log in to view your history.');
    redirect('login.php');
}

$current_user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'Student'; 
$rental_history = [];
$baseUrl = getBaseUrl();

try {
    $stmt = $pdo->prepare("
        SELECT 
            B.title, 
            R.rental_date, 
            R.due_date,
            R.return_date
        FROM 
            Rentals R
        JOIN 
            Books B ON R.book_id = B.book_id
        WHERE 
            R.user_id = :user_id 
        ORDER BY 
            R.rental_date DESC
    ");
    $stmt->execute(['user_id' => $current_user_id]);
    $rental_history = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Student rental history error: " . $e->getMessage());
    setFlashMessage('error', 'Could not load rental history due to a database error.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Librent - My Rental History</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}

body {
    background: linear-gradient(-45deg, #ffecd2, #fcb69f, #a1c4fd, #c2e9fb);
    background-size: 400% 400%;
    animation: gradientBG 10s ease infinite;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
@keyframes gradientBG {
    0% {background-position:0% 50%;}
    50% {background-position:100% 50%;}
    100% {background-position:0% 50%;}
}

/* Glass effect container */
.container {
    width: 90%;
    max-width: 950px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    animation: fadeIn 1s ease-in-out;
}
@keyframes fadeIn {
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

h2 {
    text-align: center;
    font-size: 28px;
    color: #1d3557;
    margin-bottom: 10px;
}

h3 {
    color: #1d3557;
    font-size: 20px;
    margin-bottom: 10px;
    border-left: 5px solid #457b9d;
    padding-left: 10px;
}

a {
    text-decoration: none;
    font-weight: 600;
    color: #1d3557;
}
a:hover {
    color: #457b9d;
}

/* Flash message */
.message {
    margin-bottom: 15px;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
}
.message.success {
    background-color: #d4edda;
    color: #155724;
}
.message.error {
    background-color: #f8d7da;
    color: #721c24;
}

/* Table styling */
.rental-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255,255,255,0.7);
    border-radius: 10px;
    overflow: hidden;
}
.rental-table th, .rental-table td {
    padding: 15px;
    text-align: left;
}
.rental-table th {
    background-color: #457b9d;
    color: white;
    text-transform: uppercase;
    font-size: 14px;
}
.rental-table tr:nth-child(even) {
    background-color: rgba(255,255,255,0.5);
}
.rental-table tr:hover {
    background-color: rgba(173, 216, 230, 0.4);
    transition: 0.3s ease;
}
.status-active {
    color: #e63946;
    font-weight: bold;
}
.status-returned {
    color: #3c9d4b;
    font-weight: bold;
}
.links {
    margin-bottom: 20px;
}
</style>
</head>
<body>
<div class="container">
    <h2><b><?php echo htmlspecialchars($username); ?><b>'s Rental History</b></h2>
    <div class="links">
        <a href="<?php echo $baseUrl; ?>student_dashboard.php">⟵ Back to Dashboard</a>
    </div>

    <?php displayFlashMessage(); ?>

    <h3>📚 All Rental Transactions</h3>

    <?php if (empty($rental_history)): ?>
        <p style="color:#333;">You have no current or past rental records.</p>
    <?php else: ?>
        <table class="rental-table">
            <thead>
                <tr>
                    <th>Book Title</th>
                    <th>Rented On</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rental_history as $rental): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rental['title']); ?></td>
                    <td><?php echo htmlspecialchars($rental['rental_date']); ?></td>
                    <td><?php echo htmlspecialchars($rental['due_date']); ?></td>
                    <td>
                        <?php if ($rental['return_date']): ?>
                            <span class="status-returned">Returned (<?php echo htmlspecialchars($rental['return_date']); ?>)</span>
                        <?php else: ?>
                            <span class="status-active">ACTIVE LOAN</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
