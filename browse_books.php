<?php
// FILE: browse_books.php (Student/Public Book Browser)
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// Check for user session (optional, but good practice)
$is_logged_in = isset($_SESSION['user_id']);
$baseUrl = getBaseUrl();

$books = [];
// --- Fetch all book details, including genre name ---
try {
    $stmt = $pdo->prepare("
        SELECT 
            B.book_id, B.title, B.isbn, B.publication_year, 
            B.total_copies, B.available_copies, 
            G.genre_name
        FROM 
            Books B
        LEFT JOIN 
            Genres G ON B.genre_id = G.genre_id
        ORDER BY 
            B.title ASC
    ");
    $stmt->execute();
    $books = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('Browse books error: ' . $e->getMessage());
    setFlashMessage('error', 'Could not load the book catalog due to a database error.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Library Catalog</title>
    <style>
        :root {
            --color-primary-cool: #457b9d;
            --color-background-light: #f1faee;
            --color-border-light: #a8dadc;
            --color-text-dark: #1d3557; 
        }
        body { 
            background-color: var(--color-background-light); 
            color: var(--color-text-dark); 
            font-family: Arial, sans-serif;
            margin: 0;
        }
        .container { 
            max-width: 1200px; 
            margin: 40px auto; 
            padding: 0 20px; 
        }

        /* --- Featured Image Section --- */
        .image-section {
            text-align: center;
            margin-bottom: 50px;
        }

        .image-section h3 {
            font-size: 22px;
            margin-bottom: 25px;
        }

        .image-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 25px;
            justify-content: center;
        }

        .image-box {
            width: 130px;
            height: 200px;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(145deg, #e8f0f2, #ffffff);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border: 3px solid #a8dadc;
            transition: all 0.3s ease;
        }

        .image-box:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            background: linear-gradient(145deg, #c1e3e5, #f1faee);
        }

        .image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        /* --- Book Table Section --- */
        .book-section {
            background-color: #fff; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08); 
            border: 1px solid var(--color-border-light);
        }

        .book-section h3 {
            margin-bottom: 15px;
        }

        .book-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .book-table th, .book-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .book-table th {
            background-color: var(--color-border-light); 
            color: var(--color-text-dark);
            font-weight: bold;
        }
        .book-table tr:hover {
            background-color: #f6f8f9;
        }
        .available { color: var(--color-primary-cool); font-weight: bold; }
        .unavailable { color: #e63946; }
    </style>
</head>
<body>
    <div class="container">
        <h2><b>Library Catalog Browser</b></h2>
        
        <div class="links" style="text-align: left; margin-bottom: 20px;">
            <?php if ($is_logged_in): ?>
                <a href="<?php echo $baseUrl; ?>student_dashboard.php" style="color: var(--color-primary-cool); font-weight: bold;">&laquo; Back to Dashboard</a>
            <?php else: ?>
                <a href="<?php echo $baseUrl; ?>login.php" style="color: var(--color-primary-cool); font-weight: bold;">&laquo; Login</a>
            <?php endif; ?>
        </div>

        <?php displayFlashMessage(); ?>

        <!-- ✅ Independent Book Image Section -->
        <div class="image-section">
            <h3><b>Comming Soon...</b></h3>
            <div class="image-grid">
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81iqZ2HHD-L._AC_UF1000,1000_QL80_.jpg" alt="Book 1"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/71aFt4+OTOL._AC_UF1000,1000_QL80_.jpg" alt="Book 2"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81eB+7+CkUL._AC_UF1000,1000_QL80_.jpg" alt="Book 3"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/91bYsX41DVL._AC_UF1000,1000_QL80_.jpg" alt="Book 4"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81gepf1eMqL._AC_UF1000,1000_QL80_.jpg" alt="Book 5"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/91uwocAMtSL._AC_UF1000,1000_QL80_.jpg" alt="Book 6"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81OthjkJBuL._AC_UF1000,1000_QL80_.jpg" alt="Book 7"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81af+MCATTL._AC_UF1000,1000_QL80_.jpg" alt="Book 8"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81drfTT9ZfL._AC_UF1000,1000_QL80_.jpg" alt="Book 9"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81bsw6fnUiL._AC_UF1000,1000_QL80_.jpg" alt="Book 10"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/71KilybDOoL._AC_UF1000,1000_QL80_.jpg" alt="Book 11"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/81t2CVWEsUL._AC_UF1000,1000_QL80_.jpg" alt="Book 12"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/91xrEMcvmQL._AC_UF1000,1000_QL80_.jpg" alt="Book 13"></div>
                <div class="image-box"><img src="https://m.media-amazon.com/images/I/91HHqVTAJQL._AC_UF1000,1000_QL80_.jpg" alt="Book 14"></div>
            </div>
        </div>

        <!-- ✅ Your database books -->
        <div class="book-section">
            <h3>Complete Catalog (<?php echo count($books); ?> Books)</h3>
            
            <?php if (empty($books)): ?>
                <p>The library catalog is currently empty.</p>
            <?php else: ?>
                <table class="book-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>ISBN</th>
                            <th>Genre</th>
                            <th>Year</th>
                            <th>Total Copies</th>
                            <th>Available</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['book_id']); ?></td>
                                <td><?php echo htmlspecialchars($book['title']); ?></td>
                                <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                                <td><?php echo htmlspecialchars($book['genre_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($book['publication_year'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($book['total_copies']); ?></td>
                                <td class="<?php echo $book['available_copies'] > 0 ? 'available' : 'unavailable'; ?>">
                                    <?php echo htmlspecialchars($book['available_copies']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
