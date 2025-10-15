<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$user = $_SESSION['user'] ?? null;

// Get search query and category filter
$query = trim($_GET['query'] ?? '');
$category = trim($_GET['category'] ?? '');

// Prepare SQL safely
$sql = "SELECT * FROM books WHERE 1=1";
$params = [];
$types = "";

// Search by title or author
if (!empty($query)) {
    $sql .= " AND (title LIKE ? OR author LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
    $types .= "ss";
}

// Filter by category
if (!empty($category)) {
    $sql .= " AND category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY id DESC";

$stmt = $mysqli->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library Catalog</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== BASE ===== */
body {
    font-family: 'Poppins', sans-serif;
    background: #fdfcf8;
    margin: 0;
    color: #2b1b0f;
}
header {
    background: linear-gradient(90deg, #5e4b2a, #b38b59);
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 {
    margin: 0;
    font-size: 1.8em;
    letter-spacing: 1px;
}
nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
    font-weight: 500;
    transition: opacity 0.3s;
}
nav a:hover { opacity: 0.8; }

/* ===== SEARCH BAR ===== */
.search {
    padding: 40px 20px 20px;
    text-align: center;
    background: #fff9f2;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.search form {
    display: inline-flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 10px;
}
.search input, .search select {
    padding: 10px 15px;
    border-radius: 10px;
    border: 1px solid #cbbfa6;
    font-size: 0.95em;
}
.search button {
    padding: 10px 25px;
    border: none;
    border-radius: 10px;
    background: #b38b59;
    color: white;
    cursor: pointer;
    font-size: 1em;
    transition: background 0.3s ease;
}
.search button:hover {
    background: #8c6a3f;
}

/* ===== BOOK GRID ===== */
.book-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
    justify-content: center;
    padding: 40px 20px;
}
.book-card {
    background: linear-gradient(145deg, #fffdf7, #f6f2e8);
    border-radius: 20px;
    padding: 20px;
    width: 200px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    position: relative;
    transition: transform 0.3s, box-shadow 0.3s;
}
.book-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.2);
}
.book-card img {
    width: 120px;
    height: 170px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 10px;
}
.book-card h4 {
    font-size: 1.1em;
    font-weight: 600;
    margin: 6px 0;
}
.book-card p {
    font-size: 0.9em;
    color: #5a4c3d;
    margin: 4px 0;
}

/* ===== STATUS BADGES ===== */
.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    padding: 5px 10px;
    border-radius: 8px;
    font-size: 0.8em;
    font-weight: 600;
    color: white;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.available { background: #28a745; }
.borrowed { background: #dc3545; }
.reserved { background: #ffc107; color: #333; }

/* ===== BUTTONS ===== */
.book-card button {
    margin-top: 8px;
    padding: 8px 16px;
    background: #5e4b2a;
    color: white;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 0.9em;
    transition: background 0.3s ease;
}
.book-card button:hover {
    background: #3b2c18;
}
.disabled-btn {
    background: #aaa;
    cursor: not-allowed;
}

/* ===== FOOTER ===== */
footer {
    background: linear-gradient(90deg, #5e4b2a, #b38b59);
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 0.9em;
}
</style>
</head>
<body>

<header>
    <h1><i class="fa-solid fa-book"></i> Library Catalog</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="catalog.php" style="font-weight:600; text-decoration:underline;">Catalog</a>
        <?php if($user): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </nav>
</header>

<section class="search">
    <form method="GET" action="catalog.php">
        <input type="text" name="query" placeholder="Search by title or author" value="<?= htmlspecialchars($query) ?>">
        <select name="category">
            <option value="">All Categories</option>
            <option value="Fiction" <?= $category==='Fiction'?'selected':'' ?>>Fiction</option>
            <option value="Non-Fiction" <?= $category==='Non-Fiction'?'selected':'' ?>>Non-Fiction</option>
            <option value="Science" <?= $category==='Science'?'selected':'' ?>>Science</option>
            <option value="History" <?= $category==='History'?'selected':'' ?>>History</option>
        </select>
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    </form>
</section>

<section class="book-grid">
    <?php if($result && $result->num_rows > 0): ?>
        <?php while($book = $result->fetch_assoc()): ?>
            <?php
                $status = strtolower(trim($book['status']));
                $displayStatus = ucfirst($status);
                $badgeClass = match($status) {
                    'available' => 'available',
                    'borrowed' => 'borrowed',
                    'reserved' => 'reserved',
                    default => 'available'
                };
            ?>
            <div class="book-card">
                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($displayStatus) ?></span>
                <img src="<?= htmlspecialchars($book['cover_image'] ?: 'https://via.placeholder.com/100x150') ?>" alt="Book Cover">
                <h4><?= htmlspecialchars($book['title']) ?></h4>
                <p><?= htmlspecialchars($book['author']) ?></p>

                <?php if($user && $status==='available'): ?>
                    <form method="POST" action="reserve.php">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <button type="submit"><i class="fa-solid fa-bookmark"></i> Reserve</button>
                    </form>
                <?php elseif($status==='borrowed'): ?>
                    <button class="disabled-btn" disabled><i class="fa-solid fa-hourglass-half"></i> Borrowed</button>
                <?php elseif($status==='reserved'): ?>
                    <button class="disabled-btn" disabled><i class="fa-solid fa-clock"></i> Reserved</button>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; font-size:1.1em;">No books found.</p>
    <?php endif; ?>
</section>

<footer>
    <p><i class="fa-solid fa-location-dot"></i> 123 Library St., City | 
       <i class="fa-solid fa-envelope"></i> info@library.com</p>
</footer>

</body>
</html>
