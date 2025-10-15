<?php
require_once 'db.php';
if (session_status()===PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') {
    header('Location: login.php'); exit;
}

$resId = intval($_POST['reservation_id'] ?? 0);
if($resId>0){
    $stmt = $mysqli->prepare("UPDATE reservations SET status='cancelled' WHERE id=?");
    $stmt->bind_param('i',$resId);
    $stmt->execute();
    $_SESSION['message']="Reservation cancelled successfully!";
}

header('Location: admin_dashboard.php#reservations');
exit;
