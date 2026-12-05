<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="s.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            background-color: #f6f4ef !important;
            color: #1c1917 !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: 'Inter', sans-serif !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e7e2d8 !important;
            padding: 0 36px !important;
        }
        .navbar {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 68px !important;
            background: transparent !important;
            max-width: 1280px;
            margin: 0 auto;
        }
        .logo-section {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
        }
        .logo-section img {
            width: 28px !important;
            height: 28px !important;
            filter: none !important;
        }
        .logo-text {
            color: #14534d !important;
            font-weight: 700 !important;
            font-size: 1.25rem !important;
            letter-spacing: -0.3px;
        }
        .nav-links {
            display: flex !important;
            gap: 28px !important;
        }
        .nav-links a {
            color: #57534e !important;
            text-decoration: none !important;
            font-size: 0.92rem !important;
            font-weight: 500 !important;
            transition: color 0.2s ease;
        }
        .nav-links a:hover,
        .nav-links a:first-child {
            color: #14534d !important;
        }
        .logout {
            background-color: #14534d !important;
            color: #ffffff !important;
            border: none !important;
            padding: 8px 18px !important;
            border-radius: 8px !important;
            text-decoration: none !important;
            font-size: 0.88rem !important;
            font-weight: 500 !important;
            transition: background-color 0.2s ease;
        }
        .logout:hover {
            background-color: #0f3f3a !important;
        }
        main {
            flex: 1;
            width: 100% !important;
            max-width: 1240px !important;
            margin: 0 auto !important;
            padding: 36px 24px !important;
        }
        .catalog-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 24px;
        }
        .catalog-header h2 {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 700;
            color: #1c1917;
        }
        .catalog-header p {
            margin: 4px 0 0;
            font-size: 0.88rem;
            color: #78716c;
        }
        .controls {
            display: flex;
            gap: 8px;
        }
        .nav-btn {
            background-color: #ffffff !important;
            color: #44403c !important;
            border: 1px solid #e2ddd2 !important;
            width: 38px !important;
            height: 38px !important;
            border-radius: 10px !important;
            font-size: 1.2rem !important;
            cursor: pointer;
            display: flex !important;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .nav-btn:hover {
            background-color: #14534d !important;
            color: #ffffff !important;
            border-color: #14534d !important;
        }
        .book-viewport {
            overflow: hidden;
            width: 100%;
            padding: 10px 0 24px;
        }
        .book-track {
            display: flex;
            gap: 26px;
            transition: transform 0.55s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .book-item {
            flex: 0 0 calc(25% - 19.5px);
            background-color: #ffffff;
            border: 1px solid #e7e2d8;
            border-radius: 16px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 14px rgba(28, 25, 23, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .book-item:hover {
            transform: translateY(-6px);
            border-color: #cbd5e1;
            box-shadow: 0 12px 24px rgba(28, 25, 23, 0.09);
        }
        .book-card {
            width: 100%;
            height: 310px;
            border-radius: 10px;
            overflow: hidden;
            background-color: #efece6;
            margin-bottom: 14px;
        }
        .book-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .book-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }
        .book-tag {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #14534d;
            font-weight: 700;
        }
        .book-title {
            font-weight: 600;
            font-size: 1rem;
            color: #1c1917;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .book-author {
            font-size: 0.84rem;
            color: #78716c;
            margin-bottom: 12px;
        }
        .rent-link {
            display: block;
            text-align: center;
            padding: 9px 0;
            border-radius: 8px;
            background-color: #f6f4ef;
            color: #14534d;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid #e2ddd2;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .rent-link:hover {
            background-color: #14534d;
            border-color: #14534d;
            color: #ffffff;
        }
        footer {
            background-color: #ffffff !important;
            color: #78716c !important;
            border-top: 1px solid #e7e2d8 !important;
            text-align: center !important;
            padding: 18px !important;
            font-size: 0.85rem !important;
        }
    </style>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo-section">
                <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" alt="Logo">
                <span class="logo-text">LibRent</span>
            </div>
            <nav class="nav-links">
                <a href="#">Home</a>
                <a href="manage_books.php">Manage Books</a>
                <a href="manage_users.php">Manage Users</a>
                <a href="rent_books.php">Rent Books</a>
                <a href="#">Contact</a>
            </nav>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </header>

    <main>

        <div class="book-viewport">
            <div class="book-track" id="bookTrack">
                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780735211292-L.jpg" alt="Atomic Habits">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Self-Growth</span>
                        <span class="book-title">Atomic Habits</span>
                        <span class="book-author">James Clear</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780062316097-L.jpg" alt="Sapiens">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">History</span>
                        <span class="book-title">Sapiens</span>
                        <span class="book-author">Yuval Noah Harari</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780061122415-L.jpg" alt="The Alchemist">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Fiction</span>
                        <span class="book-title">The Alchemist</span>
                        <span class="book-author">Paulo Coelho</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780857197689-L.jpg" alt="The Psychology of Money">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Finance</span>
                        <span class="book-title">The Psychology of Money</span>
                        <span class="book-author">Morgan Housel</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9781455586691-L.jpg" alt="Deep Work">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Productivity</span>
                        <span class="book-title">Deep Work</span>
                        <span class="book-author">Cal Newport</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780451524935-L.jpg" alt="1984">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Classic</span>
                        <span class="book-title">1984</span>
                        <span class="book-author">George Orwell</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9781612680194-L.jpg" alt="Rich Dad Poor Dad">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Finance</span>
                        <span class="book-title">Rich Dad Poor Dad</span>
                        <span class="book-author">Robert T. Kiyosaki</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780374533557-L.jpg" alt="Thinking, Fast and Slow">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Psychology</span>
                        <span class="book-title">Thinking, Fast and Slow</span>
                        <span class="book-author">Daniel Kahneman</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780804139298-L.jpg" alt="Zero to One">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Startups</span>
                        <span class="book-title">Zero to One</span>
                        <span class="book-author">Peter Thiel</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780132350884-L.jpg" alt="Clean Code">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Engineering</span>
                        <span class="book-title">Clean Code</span>
                        <span class="book-author">Robert C. Martin</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>

                <div class="book-item">
                    <div class="book-card">
                        <img src="https://covers.openlibrary.org/b/isbn/9780596517748-L.jpg" alt="JavaScript: The Good Parts">
                    </div>
                    <div class="book-meta">
                        <span class="book-tag">Programming</span>
                        <span class="book-title">JavaScript: The Good Parts</span>
                        <span class="book-author">Douglas Crockford</span>
                    </div>
                    <a href="rent_books.php" class="rent-link">Rent Book</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        © LibRent | By Team | Contact: xyz@gmail.com | College: Modern College
    </footer>

    <script>
        const track = document.getElementById('bookTrack');
        let isMoving = false;
        let autoTimer;

        function getStepWidth() {
            return track.querySelector('.book-item').offsetWidth + 26;
        }

        function moveNext() {
            if (isMoving) return;
            isMoving = true;
            const step = getStepWidth();
            track.style.transition = 'transform 0.55s cubic-bezier(0.25, 0.8, 0.25, 1)';
            track.style.transform = `translateX(-${step}px)`;

            track.addEventListener('transitionend', function handler() {
                track.removeEventListener('transitionend', handler);
                track.style.transition = 'none';
                track.appendChild(track.firstElementChild);
                track.style.transform = 'translateX(0)';
                isMoving = false;
            });
            resetTimer();
        }

        function movePrev() {
            if (isMoving) return;
            isMoving = true;
            const step = getStepWidth();
            track.style.transition = 'none';
            track.insertBefore(track.lastElementChild, track.firstElementChild);
            track.style.transform = `translateX(-${step}px)`;

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    track.style.transition = 'transform 0.55s cubic-bezier(0.25, 0.8, 0.25, 1)';
                    track.style.transform = 'translateX(0)';
                });
            });

            track.addEventListener('transitionend', function handler() {
                track.removeEventListener('transitionend', handler);
                isMoving = false;
            });
            resetTimer();
        }

        function resetTimer() {
            clearInterval(autoTimer);
            autoTimer = setInterval(moveNext, 3000);
        }

        autoTimer = setInterval(moveNext, 3000);
    </script>
</body>
</html>