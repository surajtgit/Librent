<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// --- Authorization Check: Only Admins can access ---
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    setFlashMessage('error', 'Access denied. Only administrators can manage books.');
    redirect('login.php');
}

$baseUrl = getBaseUrl();
$genres = [];

// --- Fetch Genres for the Add Book Dropdown ---
try {
    $stmt = $pdo->query("SELECT genre_id, genre_name FROM Genres ORDER BY genre_name ASC");
    $genres = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Fetch genres error: " . $e->getMessage());
    setFlashMessage('error', 'Could not load genres for the Add Book form.');
}

// --- Handle Form Submissions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add_book') {
        $title = trim($_POST['title']);
        $isbn = trim($_POST['isbn']);
        $total_copies = (int)$_POST['total_copies'];
        $genre_id = (int)$_POST['genre_id'];
        $author_name = trim($_POST['author_name']);

        if (empty($title) || empty($isbn) || empty($total_copies) || empty($genre_id) || empty($author_name)) {
            setFlashMessage('error', 'All Add Book fields are required.');
            redirect('manage_books.php');
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT author_id FROM Authors WHERE author_name = :author_name");
            $stmt->execute(['author_name' => $author_name]);
            $author_id = $stmt->fetchColumn();

            if (!$author_id) {
                $stmt = $pdo->prepare("INSERT INTO Authors (author_name) VALUES (:author_name)");
                $stmt->execute(['author_name' => $author_name]);
                $author_id = $pdo->lastInsertId();
            }

            $stmt = $pdo->prepare("INSERT INTO Books (title, isbn, total_copies, available_copies, genre_id)
                                   VALUES (:title, :isbn, :total_copies, :available_copies, :genre_id)");
            $stmt->execute([
                'title' => $title,
                'isbn' => $isbn,
                'total_copies' => $total_copies,
                'available_copies' => $total_copies,
                'genre_id' => $genre_id
            ]);
            $book_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare("INSERT INTO BookAuthor (book_id, author_id) VALUES (:book_id, :author_id)");
            $stmt->execute(['book_id' => $book_id, 'author_id' => $author_id]);

            $stmt = $pdo->prepare("INSERT INTO AdminLogs (admin_id, action_type, details)
                                   VALUES (:admin_id, 'ADD_BOOK', :details)");
            $stmt->execute([
                'admin_id' => $_SESSION['user_id'],
                'details' => "Added book: {$title} (ID: {$book_id})"
            ]);

            $pdo->commit();
            setFlashMessage('success', 'Book "' . htmlspecialchars($title) . '" added successfully!');
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Add book error: " . $e->getMessage());
            setFlashMessage('error', 'Failed to add book. Database error.');
        }
        redirect('manage_books.php');
    } 
    elseif ($action === 'delete_book') {
        $isbn_to_delete = trim($_POST['isbn_to_delete']);
        if (empty($isbn_to_delete)) {
            setFlashMessage('error', 'ISBN is required for deletion.');
            redirect('manage_books.php');
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("SELECT book_id, title FROM Books WHERE isbn = :isbn");
            $stmt->execute(['isbn' => $isbn_to_delete]);
            $book = $stmt->fetch();

            if (!$book) {
                setFlashMessage('error', 'No book found with ISBN: ' . htmlspecialchars($isbn_to_delete));
                $pdo->rollBack();
                redirect('manage_books.php');
            }

            $book_id = $book['book_id'];
            $book_title = $book['title'];

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM Rentals WHERE book_id = :book_id AND return_date IS NULL");
            $stmt->execute(['book_id' => $book_id]);
            if ($stmt->fetchColumn() > 0) {
                setFlashMessage('error', 'Cannot delete "' . htmlspecialchars($book_title) . '" because it has active rentals.');
                $pdo->rollBack();
                redirect('manage_books.php');
            }

            $stmt = $pdo->prepare("DELETE FROM Books WHERE book_id = :book_id");
            $stmt->execute(['book_id' => $book_id]);

            $stmt = $pdo->prepare("INSERT INTO AdminLogs (admin_id, action_type, details)
                                   VALUES (:admin_id, 'DELETE_BOOK', :details)");
            $stmt->execute([
                'admin_id' => $_SESSION['user_id'],
                'details' => "Deleted book: " . htmlspecialchars($book_title) . " (ISBN: {$isbn_to_delete})"
            ]);

            $pdo->commit();
            setFlashMessage('success', 'Book "' . htmlspecialchars($book_title) . '" deleted successfully.');
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Delete book error: " . $e->getMessage());
            setFlashMessage('error', 'Failed to delete book. Database error.');
        }
        redirect('manage_books.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Books - Librent Admin</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body {
    background: linear-gradient(-45deg, #a1c4fd, #c2e9fb, #d4fc79, #96e6a1);
    background-size: 400% 400%;
    animation: gradientShift 12s ease infinite;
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
    width: 95%;
    max-width: 1200px;
    background: rgba(255,255,255,0.2);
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
    color: #111;
    font-size: 2rem;
    margin-bottom: 20px;
    font-weight: 700;
}
.links a {
    text-decoration: none;
    color: #222;
    font-weight: 600;
}
.links a:hover {text-decoration: underline;}
.forms-container {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
    margin-top: 20px;
}
.manage-section {
    flex: 1;
    min-width: 400px;
    background: rgba(255, 255, 255, 0.85);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    text-align: left;
    transition: 0.3s;
}
.manage-section:hover {transform:translateY(-5px);}
h3 {font-size:1.3rem;color:#007bff;margin-bottom:15px;}
.delete-section h3 {color:#e63946;}
label {
    display:block;margin-bottom:5px;color:#111;font-weight:600;
}
input, select {
    width:100%;padding:10px;margin-bottom:15px;border-radius:8px;
    border:1px solid #bbb;font-size:14px;background:rgba(255,255,255,0.9);
}
.btn {
    width:100%;padding:10px;border:none;border-radius:10px;
    font-weight:bold;cursor:pointer;transition:0.3s;
}
.btn:not(.btn-delete){background-color:#007bff;color:#fff;}
.btn-delete{background-color:#e63946;color:#fff;}
.btn:hover{transform:scale(1.05);}
p.note {
    background-color:rgba(230,57,70,0.1);
    padding:8px;border-radius:8px;color:#e63946;font-weight:600;
}
/* Floating icons */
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
</style>
</head>
<body>

<img src="https://cdn-icons-png.flaticon.com/512/29/29300.png" class="floating img1">
<img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" class="floating img2">
<img src="https://cdn-icons-png.flaticon.com/512/29/29301.png" class="floating img3">
<img src="https://cdn-icons-png.flaticon.com/512/29/29303.png" class="floating img4">

<div class="container">
    <h2>📚 Manage Books Panel</h2>
    <div class="links">
        <a href="<?php echo $baseUrl; ?>admin_dashboard.php">&laquo; Back to Dashboard</a>
    </div>
    <?php displayFlashMessage(); ?>

    <div class="forms-container">
        <section class="manage-section">
            <h3>➕ Add New Book</h3>
            <form action="manage_books.php" method="POST">
                <input type="hidden" name="action" value="add_book">
                <label>Title:</label>
                <input type="text" name="title" required>
                <label>Author Name:</label>
                <input type="text" name="author_name" required>
                <label>ISBN:</label>
                <input type="text" name="isbn" required>
                <label>Total Copies:</label>
                <input type="number" name="total_copies" min="1" required>
                <label>Genre:</label>
                <select name="genre_id" required>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?php echo htmlspecialchars($genre['genre_id']); ?>">
                            <?php echo htmlspecialchars($genre['genre_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn">Add Book</button>
            </form>
        </section>

        <section class="manage-section delete-section">
            <h3>❌ Delete Book</h3>
            <p class="note">Note: Deletion will fail if the book has active rentals.</p>
            <form action="manage_books.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this book permanently?');">
                <input type="hidden" name="action" value="delete_book">
                <label>Book ISBN:</label>
                <input type="text" name="isbn_to_delete" required>
                <button type="submit" class="btn btn-delete">Delete Book</button>
            </form>
        </section>
    </div>
</div>

</body>
</html>
