<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservationId = intval($_POST['reservation_id'] ?? 0);
    $userId = intval($_SESSION['user']['id']);

    if ($reservationId > 0) {
        $stmt = $mysqli->prepare("UPDATE reservations SET status='cancelled' WHERE id=? AND user_id=?");
        $stmt->bind_param('ii', $reservationId, $userId);
        if ($stmt->execute()) {
            $_SESSION['message'] = "Reservation cancelled successfully!";
        } else {
            $_SESSION['message'] = "Failed to cancel reservation.";
        }
    }
}

header('Location: user_dashboard.php');
exit;
