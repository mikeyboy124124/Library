<?php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $copies = intval($_POST['copies'] ?? 0);
    $cover_image = trim($_POST['cover_image'] ?? '');

    
    if (!$title || !$author || $copies < 1) {
        $error = 'Please provide valid book title, author, and copies.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO books (title, author, copies, cover_image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssis', $title, $author, $copies, $cover_image);

        if ($stmt->execute()) {
            $success = "Book '$title' added successfully!";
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
<title>Add New Book</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #f0f4ff, #e0e7ff);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.container {
    max-width: 600px;
    width: 100%;
    background: white;
    padding: 30px 35px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    transition: transform 0.3s;
}
.container:hover { transform: translateY(-3px); }
h2 {
    color: #1e3a8a;
    margin-bottom: 25px;
    text-align: center;
}
.form-control {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #cbd5e1;
    transition: 0.3s;
}
.form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
}
.btn-primary {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    border: none;
    border-radius: 8px;
    transition: 0.3s;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
}
.btn-secondary {
    border-radius: 8px;
}
.error {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}
.success {
    background: #dcfce7;
    color: #15803d;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    text-align: center;
}
</style>
</head>
<body>
<div class="container">
    <h2><i class="fas fa-plus-circle"></i> Add New Book</h2>

    <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?= htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label>Book Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter book title" required>
        </div>
        <div class="mb-3">
            <label>Author</label>
            <input type="text" name="author" class="form-control" placeholder="Enter author name" required>
        </div>
        <div class="mb-3">
            <label>Copies</label>
            <input type="number" name="copies" class="form-control" min="1" placeholder="Number of copies" required>
        </div>
        <div class="mb-3">
            <label>Cover Image URL (optional)</label>
            <input type="text" name="cover_image" class="form-control" placeholder="https://example.com/cover.jpg">
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Book</button>
            <a href="admin_dashboard.php" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
        </div>
    </form>
</div>
</body>
</html>
