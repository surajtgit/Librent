<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// --- Authorization Check: Only Admins can access ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    setFlashMessage('error', 'Access denied. Only administrators can rent books.');
    redirect('login.php');
}

$baseUrl = getBaseUrl();
$default_loan_days = 14;

// --- Handle Rental Form Submission ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'rent_book') {
    $user_id = (int)($_POST['user_id'] ?? 0);
    $isbn = trim($_POST['isbn'] ?? '');
    $rental_date_input = $_POST['rental_date'] ?? date('Y-m-d');
    $due_date_input = $_POST['due_date'] ?? date('Y-m-d', strtotime("+$default_loan_days days"));

    if (empty($user_id) || empty($isbn) || empty($rental_date_input) || empty($due_date_input)) {
        setFlashMessage('error', 'All fields are required.');
        redirect($baseUrl . 'rent_books.php');
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT book_id, title, available_copies FROM Books WHERE isbn = :isbn");
        $stmt->execute(['isbn' => $isbn]);
        $book = $stmt->fetch();

        if (!$book) {
            setFlashMessage('error', 'Error: No book found with that ISBN.');
            $pdo->rollBack();
            redirect($baseUrl . 'rent_books.php');
        }

        if ($book['available_copies'] <= 0) {
            setFlashMessage('error', 'Error: Book "' . htmlspecialchars($book['title']) . '" is currently out of stock.');
            $pdo->rollBack();
            redirect($baseUrl . 'rent_books.php');
        }

        $book_id = $book['book_id'];
        $book_title = $book['title'];

        $stmt = $pdo->prepare("SELECT username FROM Users WHERE user_id = :user_id AND role = 'Student'");
        $stmt->execute(['user_id' => $user_id]);
        $user = $stmt->fetch();

        if (!$user) {
            setFlashMessage('error', 'Error: User ID ' . $user_id . ' is not a valid student.');
            $pdo->rollBack();
            redirect($baseUrl . 'rent_books.php');
        }

        $username = $user['username'];

        $stmt = $pdo->prepare("
            INSERT INTO Rentals (book_id, user_id, rental_date, due_date, return_date)
            VALUES (:book_id, :user_id, :rental_date, :due_date, NULL)
        ");
        $stmt->execute([
            'book_id' => $book_id,
            'user_id' => $user_id,
            'rental_date' => $rental_date_input,
            'due_date' => $due_date_input
        ]);

        $stmt = $pdo->prepare("UPDATE Books SET available_copies = available_copies - 1 WHERE book_id = :book_id");
        $stmt->execute(['book_id' => $book_id]);

        $pdo->commit();
        setFlashMessage('success', 'Book "' . htmlspecialchars($book_title) . '" rented successfully to ' . htmlspecialchars($username) . '. Due date: ' . $due_date_input);
        redirect($baseUrl . 'rent_books.php');

    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Rental error: " . $e->getMessage());
        setFlashMessage('error', 'Failed to complete rental transaction. Database error.');
        redirect($baseUrl . 'rent_books.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rent Book - Librent Admin</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body {
    background: linear-gradient(-45deg, #f9d423, #ff4e50, #24c6dc, #514a9d);
    background-size: 400% 400%;
    animation: gradientShift 10s ease infinite;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
@keyframes gradientShift {
    0%{background-position:0% 50%;}
    50%{background-position:100% 50%;}
    100%{background-position:0% 50%;}
}
.container {
    width: 90%;
    max-width: 800px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(25px);
    border-radius: 25px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    text-align: center;
    animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
    from{opacity:0;transform:translateY(30px);}
    to{opacity:1;transform:translateY(0);}
}
h2 {
    color: #000;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 15px;
}
.links a {
    text-decoration: none;
    color: #000;
    font-weight: 600;
}
.links a:hover {text-decoration: underline;}
.rent-section {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    margin-top: 20px;
}
label {
    display:block;margin-bottom:5px;color:#111;font-weight:600;text-align:left;
}
input {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #bbb;
    background:rgba(255,255,255,0.9);
    font-size:14px;
}
.btn {
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    font-weight:bold;
    background-color:#007bff;
    color:#fff;
    cursor:pointer;
    transition:0.3s;
}
.btn:hover {transform:scale(1.05);}
.floating {
    position:absolute;width:55px;opacity:0.5;animation:float 6s ease-in-out infinite;
}
@keyframes float {
    0%{transform:translateY(0);}
    50%{transform:translateY(-12px);}
    100%{transform:translateY(0);}
}
.img1{top:8%;left:10%;}
.img2{top:20%;right:10%;}
.img3{bottom:15%;left:15%;}
.img4{bottom:10%;right:12%;}
.img5{top:50%;left:50%;transform:translate(-50%, -50%) rotate(25deg);opacity:0.3;width:80px;}
</style>
</head>
<body>

<!-- Floating icons -->
<img src="https://cdn-icons-png.flaticon.com/512/29/29300.png" class="floating img1">
<img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" class="floating img2">
<img src="https://cdn-icons-png.flaticon.com/512/29/29301.png" class="floating img3">
<img src="https://cdn-icons-png.flaticon.com/512/29/29303.png" class="floating img4">
<img src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png" class="floating img5">

<div class="container">
    <h2>📖 Rent a Book</h2>
    <div class="links">
        <a href="<?php echo $baseUrl; ?>admin_dashboard.php">&laquo; Back to Dashboard</a>
    </div>

    <?php displayFlashMessage(); ?>

    <section class="rent-section">
        <h3 style="color:#007bff;margin-bottom:15px;">Rent Book to Student</h3>
        <form action="rent_books.php" method="POST">
            <input type="hidden" name="action" value="rent_book">
            <label>Student User ID:</label>
            <input type="number" name="user_id" placeholder="e.g., 105" min="1" required>
            <label>Book ISBN:</label>
            <input type="text" name="isbn" placeholder="Enter ISBN (e.g., 1001)" required>
            <label>Rental Date:</label>
            <input type="date" name="rental_date" value="<?php echo date('Y-m-d'); ?>" required>
            <label>Due Date:</label>
            <input type="date" name="due_date" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
            <button type="submit" class="btn">Confirm & Rent Book</button>
        </form>
    </section>
</div>
</body>
</html>
