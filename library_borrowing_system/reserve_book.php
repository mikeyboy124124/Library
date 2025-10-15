<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = intval($_SESSION['user']['id']);
    $bookId = intval($_POST['book_id'] ?? 0);

    if ($bookId > 0) {
        // Check if the user already reserved this book
        $check = $mysqli->prepare("SELECT id FROM reservations WHERE user_id = ? AND book_id = ? AND status='active'");
        $check->bind_param('ii', $userId, $bookId);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $_SESSION['message'] = "You have already reserved this book.";
        } else {
            $stmt = $mysqli->prepare("INSERT INTO reservations (user_id, book_id, reservation_date, status) VALUES (?, ?, NOW(), 'active')");
            $stmt->bind_param('ii', $userId, $bookId);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Book reserved successfully!";
            } else {
                $_SESSION['message'] = "Failed to reserve book.";
            }
        }
    }
}

header('Location: user_dashboard.php');
exit;
