<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Only admin
if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

if (empty($_POST['delete_id'])) {
    $_SESSION['message'] = "Invalid request.";
    header("Location: admin_dashboard.php#users");
    exit;
}

$userId = intval($_POST['delete_id']);

// Prevent self-delete
if ($userId === intval($_SESSION['user']['id'])) {
    $_SESSION['message'] = "You cannot delete your own account.";
    header("Location: admin_dashboard.php#users");
    exit;
}

$mysqli->begin_transaction();
try {
    $stmtCheck = $mysqli->prepare("SELECT username, role FROM users WHERE id = ?");
    $stmtCheck->bind_param("i", $userId);
    $stmtCheck->execute();
    $user = $stmtCheck->get_result()->fetch_assoc();
    if (!$user) throw new Exception("User not found.");
    if ($user['role'] === 'admin') throw new Exception("Cannot delete another admin.");

    // Delete user
    $stmtDelete = $mysqli->prepare("DELETE FROM users WHERE id = ?");
    $stmtDelete->bind_param("i", $userId);
    $stmtDelete->execute();

    $mysqli->commit();
    $_SESSION['message'] = "User '{$user['username']}' deleted successfully.";
} catch (Exception $e) {
    $mysqli->rollback();
    $_SESSION['message'] = "Error deleting user: " . $e->getMessage();
}

header("Location: admin_dashboard.php#users");
exit;
?>
