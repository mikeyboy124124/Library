<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: login.php'); exit;
}

$user = $_SESSION['user'];
$search = trim($_GET['search'] ?? '');

// Books query
$whereClause = $search !== '' 
    ? "WHERE (title LIKE '%".$mysqli->real_escape_string($search)."%' OR author LIKE '%".$mysqli->real_escape_string($search)."%')" 
    : "";
$booksResult = $mysqli->query("SELECT * FROM books $whereClause ORDER BY title ASC");

// Transactions
$uid = intval($user['id']);
$txResult = $mysqli->query("
    SELECT t.id, t.book_id, t.borrow_date, t.due_date, t.return_date, t.status, t.date_borrowed,
           b.title AS book_title, b.cover_image
    FROM transactions t
    LEFT JOIN books b ON t.book_id = b.id
    WHERE t.user_id = $uid
    ORDER BY t.date_borrowed DESC
");

// Reservations
$resResult = $mysqli->query("
    SELECT r.id AS reservation_id, r.book_id, r.reservation_date, b.title, b.cover_image
    FROM reservations r
    LEFT JOIN books b ON r.book_id = b.id
    WHERE r.user_id = $uid AND r.status = 'active'
    ORDER BY r.reservation_date DESC
");

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg,#e0f2fe,#dbeafe);
    margin:0; min-height:100vh;
}
header {
    background: linear-gradient(90deg,#2563eb,#3b82f6);
    padding:20px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    color:white;
    border-radius:0 0 20px 20px;
    box-shadow:0 6px 20px rgba(0,0,0,0.15);
}
header h2 { margin:0; font-weight:700; font-size:1.5rem; }
.logout {
    background:#ef4444; padding:10px 20px; border-radius:12px; font-weight:600; color:white; text-decoration:none; transition:0.3s;
}
.logout:hover { background:#b91c1c; transform:scale(1.05); }

.dashboard {
    max-width:1200px;
    margin:40px auto;
    padding:30px;
    background:rgba(255,255,255,0.98);
    border-radius:20px;
    box-shadow:0 15px 40px rgba(0,0,0,0.12);
    transition:0.3s;
}

.message {
    padding:16px; 
    background:#d1fae5; 
    color:#065f46; 
    border-radius:12px; 
    margin-bottom:22px; 
    text-align:center; 
    font-weight:500; 
    box-shadow:0 4px 10px rgba(0,0,0,0.08);
}

.user-info {
    background:#f0f9ff;
    border-radius:20px;
    box-shadow: inset 0 4px 10px rgba(0,0,0,0.05);
    padding:24px;
    margin-bottom:30px;
    transition:0.3s;
}
.user-info:hover { transform:translateY(-5px); }
.user-info h5 { color:#1e3a8a; margin-bottom:16px; font-weight:600; font-size:1.25rem; }
.user-info p { font-weight:500; margin-bottom:8px; font-size:0.95rem; }

.search-bar {
    margin-top:20px;
    display:flex;
    gap:10px;
}
.search-bar input {
    flex:1;
    padding:14px;
    border-radius:14px;
    border:1px solid #cbd5e1;
    font-size:14px;
    transition:0.3s;
}
.search-bar input:focus {
    border-color:#2563eb;
    box-shadow:0 0 8px rgba(37,99,235,0.25);
}
.search-bar button {
    padding:14px 24px;
    background:#2563eb;
    border:none;
    color:white;
    border-radius:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
.search-bar button:hover { background:#1d4ed8; transform:scale(1.05); }

.book-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:24px;
    margin-top:30px;
}
.book-card {
    border-radius:20px;
    overflow:hidden;
    text-align:center;
    background:#f9fafb;
    box-shadow:0 6px 20px rgba(0,0,0,0.12);
    position:relative;
    transition:0.4s;
}
.book-card:hover {
    transform:translateY(-10px);
    box-shadow:0 18px 35px rgba(0,0,0,0.2);
}
.book-card img {
    width:100%;
    height:200px;
    object-fit:cover;
    border-bottom:1px solid #e5e7eb;
}
.card-body { padding:20px; }
.book-info {
    display:flex;
    justify-content:center;
    gap:12px;
    flex-wrap:wrap;
    margin-top:14px;
}
.book-info.flex-column { 
    display:flex; 
    flex-direction:column; 
    gap:6px; 
    align-items:flex-start;
}
.book-info span {
    background:#e0f2fe;
    color:#1e3a8a;
    padding:6px 14px;
    border-radius:16px;
    font-size:13px;
    font-weight:500;
    box-shadow:0 2px 6px rgba(0,0,0,0.08);
    transition:0.3s;
}
.book-info span:hover {
    background:#2563eb;
    color:#fff;
    transform:scale(1.05);
}

.badge {
    position:absolute;
    top:12px;
    right:12px;
    padding:6px 12px;
    border-radius:12px;
    font-size:12px;
    font-weight:600;
    color:white;
    transition:0.3s;
}
.badge.available { background:linear-gradient(90deg,#16a34a,#22c55e); }
.badge.unavailable { background:linear-gradient(90deg,#dc2626,#f87171); }
.badge.no-copy { background:#f59e0b; }

.btn, .return-btn {
    background:linear-gradient(90deg,#2563eb,#3b82f6);
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
}
.btn:hover, .return-btn:hover { transform: scale(1.05); }
.return-btn { background:linear-gradient(90deg,#16a34a,#22c55e); }

.overdue { color:#dc2626; font-weight:bold; }

@media(max-width:768px){
    .search-bar{flex-direction:column;}
    .search-bar button{width:100%;}
}
</style>
</head>
<body>
<header>
    <h2>Welcome, <?= htmlspecialchars($user['username']); ?>!</h2>
    <a href="logout.php" class="logout">Logout</a>
</header>

<div class="dashboard">
    <p class="mb-4">Manage your borrowed books and explore our library collection.</p>

    <?php if($message): ?>
        <div class="message"><?= htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="user-info">
        <h5>👤 Your Information</h5>
        <p>📘 <strong>Course:</strong> <?= htmlspecialchars($user['course'] ?? '-'); ?></p>
        <p>🎓 <strong>Year:</strong> <?= htmlspecialchars($user['year'] ?? '-'); ?></p>
        <p>🏠 <strong>Address:</strong> <?= htmlspecialchars($user['address'] ?? '-'); ?></p>
    </div>

    <form class="search-bar" method="get">
        <input type="text" name="search" placeholder="Search books by title or author..." value="<?= htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>

   <h3 class="mt-5">📚 Available Books</h3>
<div class="book-grid">
    <?php if($booksResult && $booksResult->num_rows > 0): ?>
        <?php while($book = $booksResult->fetch_assoc()): ?>
            <?php $copies = isset($book['copies']) ? intval($book['copies']) : 0; ?>
            <div class="book-card">
                <img src="<?= htmlspecialchars($book['cover_image'] ?: 'https://via.placeholder.com/300x180?text=No+Cover'); ?>" alt="Book Cover">
                <span class="badge <?= $copies>0?'available':'no-copy'; ?>">
                    <?= $copies>0?'Available':'No Copies'; ?>
                </span>
                <div class="card-body">
                    <h5><?= htmlspecialchars($book['title']); ?></h5>
                    <div class="book-info">
                        <span>Author: <?= htmlspecialchars($book['author']); ?></span>
                        <span>Copies: <?= $copies; ?></span>
                    </div>

                    <?php if($copies > 0): ?>
                        <!-- Borrow Form -->
                        <form method="post" action="borrow_book.php" class="mt-2">
                            <input type="hidden" name="book_id" value="<?= intval($book['id']); ?>">
                            <label for="due_date_<?= $book['id']; ?>" class="form-label small">Select Due Date (optional):</label>
                            <input type="date" 
                                   name="due_date" 
                                   id="due_date_<?= $book['id']; ?>" 
                                   class="form-control mb-2"
                                   min="<?= date('Y-m-d'); ?>" 
                                   value="<?= date('Y-m-d', strtotime('+7 days')); ?>">
                            <button type="submit" class="btn w-100">Borrow</button>
                        </form>
                    <?php else: ?>
                        <!-- Reserve Form -->
                        <form method="post" action="reserve_book.php" class="mt-2">
                            <input type="hidden" name="book_id" value="<?= intval($book['id']); ?>">
                            <button type="submit" class="btn w-100" style="background:#f59e0b;">Reserve</button>
                        </form>
                    <?php endif; ?>

                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-center text-muted mt-3">No available books found.</p>
    <?php endif; ?>
</div>


    <h3 class="mt-5">📖 Your Borrowed Books</h3>
    <?php if($txResult && $txResult->num_rows > 0): ?>
        <div class="book-grid">
            <?php while($tx = $txResult->fetch_assoc()): 
                $status = strtolower($tx['status'] ?? 'borrowed');
                $due = $tx['due_date'] ?? '';
                $isOverdue = ($status === 'borrowed' && strtotime($due) < time());
            ?>
            <div class="book-card">
                <img src="<?= htmlspecialchars($tx['cover_image'] ?: 'https://via.placeholder.com/300x180?text=No+Cover'); ?>" alt="Book Cover">
                <span class="badge <?= $status==='returned' ? 'unavailable' : ($isOverdue ? 'unavailable' : 'available'); ?>">
                    <?= $status==='returned' ? 'Returned' : ($isOverdue ? 'Overdue' : 'Borrowed'); ?>
                </span>
                <div class="card-body">
                    <h5><?= htmlspecialchars($tx['book_title']); ?></h5>
                    <div class="book-info flex-column">
                        <span>Borrowed: <?= htmlspecialchars($tx['date_borrowed']); ?></span>
                        <span>Due: <span class="<?= $isOverdue ? 'overdue' : ''; ?>"><?= htmlspecialchars($due); ?></span></span>
                        <span>Status: <?= ucfirst($status); ?></span>
                    </div>
                    <?php if($status==='borrowed'): ?>
                    <form method="post" action="return_book.php" class="mt-2">
                        <input type="hidden" name="transaction_id" value="<?= intval($tx['id']); ?>">
                        <button type="submit" class="return-btn w-100">Return</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="text-center text-muted">You haven't borrowed any books yet.</p>
    <?php endif; ?>
    <h3 class="mt-5">📌 Your Reserved Books</h3>
<?php if($resResult && $resResult->num_rows > 0): ?>
    <div class="book-grid">
        <?php while($res = $resResult->fetch_assoc()): ?>
            <div class="book-card">
                <img src="<?= htmlspecialchars($res['cover_image'] ?: 'https://via.placeholder.com/300x180?text=No+Cover'); ?>" alt="Book Cover">
                <span class="badge unavailable">Reserved</span>
                <div class="card-body">
                    <h5><?= htmlspecialchars($res['title']); ?></h5>
                    <div class="book-info flex-column">
                        <span>Reservation Date: <?= htmlspecialchars($res['reservation_date']); ?></span>
                        <span>Status: Active</span>
                    </div>
                    <!-- Cancel Reservation Form -->
                    <form method="post" action="cancel_reservation.php" class="mt-2">
                        <input type="hidden" name="reservation_id" value="<?= intval($res['reservation_id']); ?>">
                        <button type="submit" class="btn w-100" style="background:#ef4444;">Cancel Reservation</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <p class="text-center text-muted">You have no active reservations.</p>
<?php endif; ?>

</div>
</body>
</html>
