<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function fetchSingleValue($mysqli, $query) {
    return $mysqli->query($query)->fetch_assoc()['total'] ?? 0;
}
function fetchBooks($mysqli, $limit = 6) {
    $stmt = $mysqli->prepare("SELECT id, title, author, cover_image, status FROM books ORDER BY id DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    return $stmt->get_result();
}
function fetchCategories($mysqli) {
    $result = $mysqli->query("SELECT DISTINCT category FROM books");
    $categories = [];
    while($row = $result->fetch_assoc()) $categories[] = $row['category'];
    return $categories;
}

$totalBooks = fetchSingleValue($mysqli, "SELECT COUNT(*) as total FROM books");
$availableBooks = fetchSingleValue($mysqli, "SELECT COUNT(*) as total FROM books WHERE status='available'");
$totalMembers = fetchSingleValue($mysqli, "SELECT COUNT(*) as total FROM users");
$featuredBooksResult = fetchBooks($mysqli);
$categories = fetchCategories($mysqli);
$user = $_SESSION['user'] ?? null;
$searchQuery = $_GET['query'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Library System | Homepage</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
/* ===== Base ===== */
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:'Poppins',sans-serif;
    background:url('https://images.unsplash.com/photo-1576109122683-8cbf8e6d9b7d?auto=format&fit=crop&w=1470&q=80') no-repeat center center fixed;
    background-size:cover;
    color:#2e2e2e;
    min-height:100vh;
    display:flex;
    flex-direction:column;
    backdrop-filter:blur(3px);
}
a{text-decoration:none;}

/* ===== Overlay ===== */
body::before{
    content:"";
    position:fixed;
    top:0;left:0;right:0;bottom:0;
    background:rgba(0,0,0,0.4);
    z-index:-1;
}

/* ===== Header ===== */
header{
    background:rgba(44,30,22,0.85);
    backdrop-filter:blur(8px);
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    position:sticky;
    top:0;
    z-index:1000;
    box-shadow:0 4px 20px rgba(0,0,0,0.5);
}
header h1{
    color:#f8f4ec;
    font-family:'Merriweather',serif;
    font-size:1.9em;
    font-weight:700;
    letter-spacing:1px;
}
nav a{
    color:#f8f4ec;
    margin-left:20px;
    font-weight:500;
    position:relative;
}
nav a::after{
    content:'';
    position:absolute;
    width:0%;
    height:2px;
    bottom:-3px;
    left:0;
    background:#d4af37;
    transition:0.3s;
}
nav a:hover::after{width:100%;}

/* ===== Card Section ===== */
.card-section{
    background:rgba(255,255,255,0.92);
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    padding:40px;
    margin:40px auto;
    max-width:1100px;
    animation:fadeIn 1s ease;
}
@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px);}
    to{opacity:1;transform:translateY(0);}
}

/* ===== Hero Section ===== */
.hero h2{
    color:#4b2e05;
    font-family:'Merriweather',serif;
    font-size:2.4em;
    font-weight:700;
    margin-bottom:10px;
}
.hero p{
    color:#4b4b4b;
    font-size:1.1em;
}

/* ===== Stats ===== */
.stats{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
    margin-top:25px;
}
.stats div{
    background:linear-gradient(145deg,#b4845c,#6b3e2e);
    color:white;
    padding:20px 35px;
    border-radius:16px;
    box-shadow:0 6px 12px rgba(0,0,0,0.25);
    font-weight:600;
    text-align:center;
    transition:transform 0.3s ease;
}
.stats div:hover{transform:scale(1.08);}

/* ===== Search Bar ===== */
.search-bar{
    margin-top:25px;
    text-align:center;
}
.search-bar input{
    padding:12px;
    width:320px;
    border-radius:12px;
    border:1.5px solid #d1b48c;
    outline:none;
    transition:0.3s;
}
.search-bar input:focus{border-color:#b97a56;box-shadow:0 0 6px #b97a56;}
.search-bar button{
    padding:12px 22px;
    background:#6b3e2e;
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    transition:0.3s;
    margin-left:5px;
}
.search-bar button:hover{background:#4b2e05;}

/* ===== Featured Books ===== */
.carousel{
    display:flex;
    overflow-x:auto;
    gap:20px;
    padding:20px 0;
    scroll-behavior:smooth;
}
.carousel::-webkit-scrollbar{display:none;}
.book-card{
    background:#fffaf3;
    border-radius:16px;
    padding:15px;
    width:180px;
    text-align:center;
    box-shadow:0 8px 18px rgba(0,0,0,0.25);
    flex-shrink:0;
    position:relative;
    transition:transform 0.3s, box-shadow 0.3s;
}
.book-card:hover{
    transform:translateY(-6px);
    box-shadow:0 12px 26px rgba(0,0,0,0.3);
}
.book-card img{
    width:100px;
    height:150px;
    object-fit:cover;
    margin-bottom:10px;
    border-radius:8px;
}
.badge{
    position:absolute;
    top:10px;left:10px;
    padding:4px 8px;
    border-radius:5px;
    font-size:0.8em;
    color:white;
    font-weight:600;
}
.available{background:#2e8b57;}
.borrowed{background:#c0392b;}
.reserved{background:#f4d03f;color:#333;}
.book-card button{
    margin-top:8px;
    padding:6px 12px;
    background:#6b3e2e;
    color:white;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-size:0.9em;
    transition:0.3s;
}
.book-card button:hover{background:#4b2e05;}

/* ===== Categories ===== */
.categories a{
    display:inline-block;
    margin:8px;
    padding:10px 18px;
    background:#b97a56;
    color:white;
    border-radius:12px;
    font-weight:500;
    transition:0.3s;
}
.categories a:hover{background:#6b3e2e;}

/* ===== Announcements ===== */
.announcements ul{padding-left:20px;list-style-type:disc;}
.announcements li{margin:6px 0;}

/* ===== Footer ===== */
footer{
    background:rgba(44,30,22,0.9);
    color:#f8f4ec;
    text-align:center;
    padding:20px;
    margin-top:auto;
    font-size:0.9em;
    font-family:'Merriweather',serif;
}
footer p{margin:5px 0;}

/* ===== Responsive ===== */
@media(max-width:600px){
    header{flex-direction:column;align-items:center;}
    .stats{flex-direction:column;align-items:center;}
    .book-card{width:80%;}
    .search-bar input{width:70%;}
    .carousel{flex-direction:column;align-items:center;}
}
</style>
</head>
<body>

<header>
    <div class="nav-container">
        <h1 class="logo">
            <i class="fa-solid fa-book-open"></i>
            <span>KCC Library</span>
        </h1>

        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="menu-icon"><i class="fa-solid fa-bars"></i></label>

        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="catalog.php">Catalog</a>
            <?php if($user): ?>
                <a href="dashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
            <a href="contact.php">Contact</a>
        </nav>
    </div>
</header>

<style>
/* ===== Enhanced Header Design ===== */
header {
    background: rgba(43, 27, 15, 0.85);
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 25px rgba(0,0,0,0.4);
    position: sticky;
    top: 0;
    width: 100%;
    z-index: 1000;
}

.nav-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 15px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}

/* Logo Style */
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #f8f4ec;
    font-family: 'Merriweather', serif;
    font-size: 1.8em;
    font-weight: 700;
    letter-spacing: 1px;
    transition: transform 0.3s ease;
}
.logo i {
    color: #d4af37;
    text-shadow: 0 0 10px rgba(212,175,55,0.8);
}
.logo:hover {
    transform: scale(1.05);
}

/* Navbar Links */
.navbar {
    display: flex;
    align-items: center;
    gap: 25px;
    transition: 0.3s;
}
.navbar a {
    color: #f8f4ec;
    font-weight: 500;
    position: relative;
    letter-spacing: 0.5px;
    transition: 0.3s;
}
.navbar a::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    bottom: -4px;
    left: 0;
    background: #d4af37;
    transition: width 0.3s ease;
}
.navbar a:hover {
    color: #d4af37;
}
.navbar a:hover::after {
    width: 100%;
}

/* ===== Mobile Menu ===== */
.menu-icon {
    display: none;
    color: #f8f4ec;
    font-size: 1.5em;
    cursor: pointer;
}
#menu-toggle {
    display: none;
}
@media (max-width: 768px) {
    .menu-icon {
        display: block;
    }
    .navbar {
        width: 100%;
        flex-direction: column;
        background: rgba(43, 27, 15, 0.95);
        position: absolute;
        top: 100%;
        left: 0;
        overflow: hidden;
        max-height: 0;
        opacity: 0;
        visibility: hidden;
        transition: all 0.4s ease;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
    #menu-toggle:checked ~ .navbar {
        max-height: 400px;
        opacity: 1;
        visibility: visible;
        padding: 20px 0;
    }
    .navbar a {
        padding: 12px 0;
        width: 100%;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
}
</style>


<section class="hero card-section">
    <div class="hero-content">
        <div class="hero-text">
            <h2>Welcome <?= htmlspecialchars($user['name'] ?? 'to The KCC Library') ?>!</h2>
            <p>Step into a world of wisdom and imagination — browse, borrow, and discover your next favorite read.</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <i class="fa-solid fa-book"></i>
                <h4>Total Books</h4>
                <p><?= $totalBooks ?></p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-check-circle"></i>
                <h4>Available</h4>
                <p><?= $availableBooks ?></p>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-users"></i>
                <h4>Members</h4>
                <p><?= $totalMembers ?></p>
            </div>
        </div>

        <form class="search-bar" method="GET" action="">
            <input type="text" name="query" placeholder="Search by title, author, ISBN..." value="<?= htmlspecialchars($searchQuery) ?>">
            <button type="submit"><i class="fa-solid fa-search"></i> Search</button>
        </form>
    </div>
</section>

<style>
/* ===== HERO SECTION ENHANCED ===== */
.hero {
    position: relative;
    background: url('https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
    color: #fff;
    border-radius: 20px;
    overflow: hidden;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* Dark overlay */
.hero::before {
    content: "";
    position: absolute;
    top:0; left:0; right:0; bottom:0;
    background: linear-gradient(to bottom right, rgba(0,0,0,0.6), rgba(43,27,15,0.85));
    z-index: 0;
}

.hero-content {
    position: relative;
    z-index: 1;
    padding: 80px 30px;
    max-width: 900px;
    margin: 0 auto;
    animation: fadeIn 1.2s ease;
}

/* Headline */
.hero-text h2 {
    font-family: 'Merriweather', serif;
    font-size: 2.5em;
    color: #f8f4ec;
    margin-bottom: 15px;
    text-shadow: 0 3px 8px rgba(0,0,0,0.5);
}
.hero-text p {
    font-size: 1.1em;
    color: #f0e9dc;
    margin-bottom: 40px;
}

/* Stats Cards */
.stats {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
    margin-bottom: 40px;
}
.stat-card {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 15px;
    padding: 20px 35px;
    width: 180px;
    color: #f8f4ec;
    box-shadow: 0 6px 15px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
}
.stat-card i {
    font-size: 2em;
    color: #d4af37;
    margin-bottom: 10px;
}
.stat-card h4 {
    font-size: 1em;
    color: #f8f4ec;
    margin-bottom: 5px;
    letter-spacing: 1px;
}
.stat-card p {
    font-size: 1.4em;
    font-weight: 700;
    color: #fff;
}

/* Search Bar */
.search-bar {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}
.search-bar input {
    padding: 14px 16px;
    width: 350px;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 1em;
    background: rgba(255,255,255,0.9);
    transition: 0.3s;
}
.search-bar input:focus {
    box-shadow: 0 0 10px #d4af37;
}
.search-bar button {
    padding: 14px 22px;
    background: #d4af37;
    color: #2b1b0f;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s, transform 0.2s;
}
.search-bar button:hover {
    background: #b68a2d;
    transform: translateY(-2px);
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Responsive */
@media(max-width: 600px) {
    .hero-content { padding: 50px 20px; }
    .hero-text h2 { font-size: 1.8em; }
    .search-bar input { width: 70%; }
    .stat-card { width: 90%; }
}
</style>


<section class="featured-books card-section">
    <h3><i class="fa-solid fa-star"></i> Featured Books</h3>
    <div class="carousel">
        <?php while($book = $featuredBooksResult->fetch_assoc()): ?>
        <?php
            // Normalize status for display
            $status = strtolower(trim($book['status']));
            $displayStatus = ucfirst($status);
            $badgeClass = match($status) {
                'available' => 'available',
                'borrowed'  => 'borrowed',
                'reserved'  => 'reserved',
                default     => 'unknown'
            };
        ?>
        <div class="book-card">
            <span class="badge <?= $badgeClass ?>">
                <?= htmlspecialchars($displayStatus) ?>
            </span>

            <img src="<?= htmlspecialchars($book['cover_image'] ?: 'https://via.placeholder.com/100x150') ?>" alt="Book Cover">

            <h4><?= htmlspecialchars($book['title']) ?></h4>
            <p class="author"><?= htmlspecialchars($book['author']) ?></p>

            <?php if ($user && $status === 'available'): ?>
                <form method="POST" action="reserve.php">
                    <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                    <button type="submit"><i class="fa-solid fa-bookmark"></i> Reserve</button>
                </form>
            <?php elseif ($status === 'borrowed'): ?>
                <button class="disabled-btn" disabled><i class="fa-solid fa-hourglass-half"></i> Borrowed</button>
            <?php elseif ($status === 'reserved'): ?>
                <button class="disabled-btn" disabled><i class="fa-solid fa-clock"></i> Reserved</button>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<style>
/* ===== FEATURED BOOKS SECTION ===== */
.featured-books {
    margin: 80px auto;
    max-width: 1100px;
    text-align: center;
}

.featured-books h3 {
    font-family: 'Merriweather', serif;
    font-size: 2em;
    margin-bottom: 40px;
    color: #2b1b0f;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    display: inline-block;
}
.featured-books h3::after {
    content: "";
    display: block;
    width: 80px;
    height: 3px;
    background: #d4af37;
    margin: 10px auto 0;
    border-radius: 5px;
}

/* Carousel Layout */
.carousel {
    display: flex;
    overflow-x: auto;
    gap: 25px;
    scroll-behavior: smooth;
    padding-bottom: 10px;
}
.carousel::-webkit-scrollbar {
    height: 10px;
}
.carousel::-webkit-scrollbar-thumb {
    background: #d4af37;
    border-radius: 10px;
}
.carousel::-webkit-scrollbar-track {
    background: #f2eee8;
}

/* Book Cards */
.book-card {
    flex: 0 0 180px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    padding: 15px;
    transition: all 0.3s ease;
    position: relative;
    text-align: center;
}
.book-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}
.book-card img {
    width: 120px;
    height: 170px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
.book-card h4 {
    font-size: 1.1em;
    color: #2b1b0f;
    margin-bottom: 4px;
    font-weight: 700;
}
.book-card .author {
    font-size: 0.9em;
    color: #6b4c2c;
    margin-bottom: 10px;
    font-style: italic;
}

/* Status Badge */
.badge {
    position: absolute;
    top: 10px;
    left: 10px;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 0.8em;
    font-weight: bold;
    text-transform: uppercase;
    color: #fff;
}
.badge.available { background: #2ecc71; }
.badge.borrowed { background: #e74c3c; }
.badge.reserved { background: #f1c40f; color: #2b1b0f; }

/* Reserve Button */
.book-card form {
    margin-top: 10px;
}
.book-card button {
    background: #d4af37;
    color: #2b1b0f;
    border: none;
    padding: 8px 14px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    transition: background 0.3s, transform 0.2s;
}
.book-card button:hover {
    background: #b68a2d;
    transform: translateY(-2px);
}

/* Responsive */
@media(max-width: 600px) {
    .book-card { flex: 0 0 70%; margin: auto; }
    .book-card img { width: 100px; height: 150px; }
}
</style>


<section class="categories card-section">
    <h3><i class="fa-solid fa-layer-group"></i> Browse by Category</h3>
    <div class="category-grid">
        <?php foreach($categories as $cat): ?>
            <a href="catalog.php?category=<?= urlencode($cat) ?>" class="category-card">
                <i class="fa-solid fa-book"></i>
                <span><?= htmlspecialchars($cat) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<style>
/* ===== CATEGORIES SECTION ===== */
.categories {
    margin: 80px auto;
    max-width: 1100px;
    text-align: center;
}

.categories h3 {
    font-family: 'Merriweather', serif;
    font-size: 2em;
    margin-bottom: 40px;
    color: #2b1b0f;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    display: inline-block;
}
.categories h3::after {
    content: "";
    display: block;
    width: 80px;
    height: 3px;
    background: #d4af37;
    margin: 10px auto 0;
    border-radius: 5px;
}

/* Category Grid */
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 25px;
    justify-content: center;
    padding: 10px 20px;
}

/* Category Card Design */
.category-card {
    background: linear-gradient(145deg, #fff7e6, #f2eee8);
    border: 1px solid #e0d6c1;
    border-radius: 15px;
    padding: 25px 15px;
    text-decoration: none;
    color: #2b1b0f;
    font-weight: 600;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.category-card i {
    font-size: 1.8em;
    color: #d4af37;
    margin-bottom: 10px;
    transition: transform 0.3s ease;
}
.category-card span {
    font-size: 1em;
    letter-spacing: 0.5px;
}
.category-card:hover {
    background: #fffaf0;
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    border-color: #d4af37;
}
.category-card:hover i {
    transform: rotate(-10deg) scale(1.1);
}

/* Responsive */
@media(max-width: 600px) {
    .categories h3 { font-size: 1.6em; }
    .category-card { padding: 20px 10px; }
}
</style>


<section class="announcements card-section">
    <h3><i class="fa-solid fa-bullhorn"></i> Library Announcements</h3>
    <div class="announcement-board">
        <ul>
            <li><i class="fa-solid fa-calendar-days"></i> <strong>Book Fair:</strong> October 20</li>
            <li><i class="fa-solid fa-star"></i> <strong>New Arrivals:</strong> Historical Fiction section updated</li>
            <li><i class="fa-solid fa-mug-saucer"></i> <strong>Renovation:</strong> Quiet Reading Room this week</li>
        </ul>
    </div>
</section>

<footer>
    <div class="footer-content">
        <p><i class="fa-solid fa-location-dot"></i> 123 Library Ave, City</p>
        <p><i class="fa-solid fa-envelope"></i> info@grandlibrary.com | <i class="fa-solid fa-phone"></i> 123-456-7890</p>
        <p>&copy; <?= date('Y') ?> <strong>The Grand Library</strong>. All rights reserved.</p>
    </div>
</footer>

<style>
/* ===== ANNOUNCEMENTS SECTION ===== */
.announcements {
    background: #fdfaf4;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 40px 30px;
    max-width: 900px;
    margin: 80px auto;
    position: relative;
    overflow: hidden;
    border: 1px solid #e6dec4;
}
.announcements::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 5px;
    background: linear-gradient(90deg, #d4af37, #b8860b, #d4af37);
}
.announcements h3 {
    font-family: 'Merriweather', serif;
    font-size: 2em;
    color: #2b1b0f;
    margin-bottom: 25px;
    text-align: center;
    letter-spacing: 1px;
    position: relative;
}
.announcement-board {
    background: linear-gradient(145deg, #fff7e1, #f6f1e1);
    padding: 25px 30px;
    border-radius: 15px;
    border-left: 6px solid #d4af37;
    box-shadow: inset 0 0 10px rgba(0,0,0,0.1);
}
.announcement-board ul {
    list-style: none;
    padding-left: 0;
    margin: 0;
}
.announcement-board li {
    font-size: 1.05em;
    margin: 15px 0;
    color: #3a2d1f;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255,255,255,0.6);
    padding: 10px 15px;
    border-radius: 10px;
    transition: background 0.3s ease, transform 0.3s ease;
}
.announcement-board li:hover {
    background: #fff9e6;
    transform: translateX(5px);
}
.announcement-board i {
    color: #d4af37;
    font-size: 1.2em;
}

/* ===== FOOTER ===== */
footer {
    background: linear-gradient(180deg, #1e130c, #2b1b0f);
    color: #f1e6c4;
    text-align: center;
    padding: 40px 20px;
    margin-top: 80px;
    box-shadow: inset 0 5px 15px rgba(0,0,0,0.4);
    border-top: 2px solid #d4af37;
}
.footer-content p {
    margin: 8px 0;
    font-size: 0.95em;
    letter-spacing: 0.5px;
}
.footer-content i {
    color: #d4af37;
    margin-right: 6px;
}

/* Hover Glow Effect */
footer:hover {
    box-shadow: inset 0 8px 25px rgba(212, 175, 55, 0.2);
}

/* Responsive */
@media (max-width: 600px) {
    .announcements { padding: 25px; }
    .announcement-board li { font-size: 0.95em; }
    footer { font-size: 0.9em; }
}
</style>


</body>
</html>
