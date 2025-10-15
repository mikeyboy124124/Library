<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Restrict access to admin only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

$book_id = intval($_GET['id'] ?? 0);
if (!$book_id) {
    header('Location: admin_dashboard.php');
    exit;
}

// Fetch book
$stmt = $mysqli->prepare("SELECT * FROM books WHERE id=? LIMIT 1");
$stmt->bind_param('i', $book_id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    $error = 'Book not found.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $copies = intval($_POST['copies'] ?? 0);
    $cover_image = trim($_POST['cover_image'] ?? '');

    if (!$title || !$author || $copies < 1) {
        $error = 'Please provide valid book title, author, and copies.';
    } else {
        $stmt = $mysqli->prepare("UPDATE books SET title=?, author=?, copies=?, cover_image=? WHERE id=?");
        $stmt->bind_param('ssisi', $title, $author, $copies, $cover_image, $book_id);
        if ($stmt->execute()) {
            $success = "Book '$title' updated successfully!";
            $book = ['title'=>$title,'author'=>$author,'copies'=>$copies,'cover_image'=>$cover_image];
        } else {
            $error = "Database error: " . $mysqli->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; background:linear-gradient(135deg,#e0f2fe,#dbeafe); min-height:100vh; margin:0; }
.container { max-width:600px; margin:50px auto; background:white; padding:30px; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,0.12); }
h2 { color:#1e3a8a; margin-bottom:25px; }
.btn-primary { background:#2563eb; border:none; }
.btn-primary:hover { background:#1d4ed8; }
.btn-secondary { background:#6b7280; border:none; color:white; }
.btn-secondary:hover { background:#4b5563; }
.error { background:#fee2e2; color:#b91c1c; padding:12px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:500; }
.success { background:#dcfce7; color:#15803d; padding:12px; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:500; }
.cover-preview { width:150px; height:220px; object-fit:cover; border-radius:8px; margin-bottom:15px; border:1px solid #cbd5e1; }
@media(max-width:576px){ .cover-preview{ width:100%; height:auto; } }
</style>
</head>
<body>
<div class="container">
    <h2>✏️ Edit Book</h2>

    <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if($book): ?>
    <!-- Cover preview -->
    <?php if($book['cover_image']): ?>
        <div class="text-center">
            <img src="<?= htmlspecialchars($book['cover_image']); ?>" alt="Cover Preview" class="cover-preview">
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Book Title</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($book['title']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Author</label>
            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($book['author']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Copies</label>
            <input type="number" name="copies" class="form-control" value="<?= intval($book['copies']); ?>" min="1" required>
        </div>
        <div class="mb-3">
            <label>Cover Image URL (optional)</label>
            <input type="text" name="cover_image" class="form-control" value="<?= htmlspecialchars($book['cover_image']); ?>" placeholder="https://example.com/cover.jpg">
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary">Update Book</button>
            <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
    <?php endif; ?>
</div>
</body>
</html>
