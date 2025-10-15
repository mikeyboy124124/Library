<?php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$book_id = intval($_GET['id'] ?? 0);
if ($book_id) {
    $stmt = $mysqli->prepare("DELETE FROM books WHERE id=?");
    $stmt->bind_param('i', $book_id);
    $stmt->execute();
}

header('Location: admin_dashboard.php');
exit;
