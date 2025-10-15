<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['user'])) { 
    header('Location: login.php'); 
    exit; 
}

// Safe input helper
function safe_input($key) {
    return trim($_POST[$key] ?? '');
}

// Add book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $title = safe_input('title');
    $author = safe_input('author');
    $copies = intval($_POST['copies'] ?? 0);
    $cover = filter_var(safe_input('cover'), FILTER_SANITIZE_URL);

    // Fallback placeholder
    if (!$cover || !filter_var($cover, FILTER_VALIDATE_URL)) {
        $cover = 'https://via.placeholder.com/150x220?text=No+Cover';
    }

    if ($title) {
        $stmt = $mysqli->prepare('INSERT INTO books (title, author, copies, cover_image, created_at) VALUES (?, ?, ?, ?, NOW())');
        $stmt->bind_param('ssis', $title, $author, $copies, $cover);
        $stmt->execute();
    }
}

// Fetch books
$books = [];
$res = $mysqli->query('SELECT id, title, author, copies, cover_image FROM books ORDER BY title');
if ($res) {
    while ($r = $res->fetch_assoc()) {
        if (empty($r['cover_image'])) {
            $r['cover_image'] = 'https://via.placeholder.com/150x220?text=No+Cover';
        }
        $books[] = $r;
    }
}

include 'inc_header.php';
?>

<div class="card" style="padding:20px; margin:20px auto; max-width:1200px;">
    <h1>Books <small style="color:#6b7280">(<?= count($books) ?>)</small></h1>

    <!-- Add Book Form -->
    <form method="post" style="display:flex; flex-wrap:wrap; gap:10px; margin-bottom:30px;">
        <input name="title" placeholder="Title" required style="flex:1; padding:8px;">
        <input name="author" placeholder="Author" style="flex:1; padding:8px;">
        <input name="copies" type="number" value="1" min="0" style="width:100px; padding:8px;">
        <input name="cover" placeholder="Cover Image URL" style="flex:2; padding:8px;">
        <button class="btn" name="add_book" style="padding:10px 20px; background:#2563eb; color:white; border:none; border-radius:8px; cursor:pointer;">Add Book</button>
    </form>

    <!-- Books Grid -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(150px, 1fr)); gap:20px;">
        <?php foreach($books as $b): ?>
            <div style="background:#f9fafb; border-radius:12px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.1); transition:0.3s;">
                <img src="<?= htmlspecialchars($b['cover_image'], ENT_QUOTES) ?>" 
                     alt="<?= htmlspecialchars($b['title'], ENT_QUOTES) ?>" 
                     style="width:100%; height:220px; object-fit:cover;">
                <div style="padding:10px;">
                    <h5 style="margin:0 0 5px 0; font-size:16px;"><?= htmlspecialchars($b['title']) ?></h5>
                    <p style="margin:0 0 5px 0; font-size:14px; color:#374151;">Author: <?= htmlspecialchars($b['author']) ?></p>
                    <p style="margin:0; font-size:13px; color:#6b7280;">Copies: <?= intval($b['copies']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'inc_footer.php'; ?>
 