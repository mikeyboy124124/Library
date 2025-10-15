<?php
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

$book_id = intval($_POST['book_id'] ?? 0);
$user_id = intval($_SESSION['user']['id']);

// Optional: user can provide a custom due date (YYYY-MM-DD)
$custom_due_date = $_POST['due_date'] ?? null;

if ($book_id <= 0) {
    $_SESSION['message'] = "Invalid book selection.";
    header("Location: user_dashboard.php");
    exit;
}

function updateBookStatus($mysqli, $book_id) {
    $stmtCheck = $mysqli->prepare("SELECT copies FROM books WHERE id = ?");
    $stmtCheck->bind_param("i", $book_id);
    $stmtCheck->execute();
    $copies = $stmtCheck->get_result()->fetch_assoc()['copies'] ?? 0;
    $stmtCheck->close();

    $status = $copies > 0 ? 'available' : 'unavailable';
    $stmtUpdate = $mysqli->prepare("UPDATE books SET status = ? WHERE id = ?");
    $stmtUpdate->bind_param("si", $status, $book_id);
    $stmtUpdate->execute();
    $stmtUpdate->close();
}

$mysqli->begin_transaction();

try {
    $stmtBook = $mysqli->prepare("SELECT title, copies FROM books WHERE id = ? FOR UPDATE");
    $stmtBook->bind_param("i", $book_id);
    $stmtBook->execute();
    $book = $stmtBook->get_result()->fetch_assoc();
    $stmtBook->close();

    if (!$book) throw new Exception("Book not found.");
    if ($book['copies'] <= 0) throw new Exception("Sorry, '{$book['title']}' is out of stock.");

    $stmtCheckBorrow = $mysqli->prepare("
        SELECT COUNT(*) AS cnt 
        FROM transactions 
        WHERE user_id = ? AND book_id = ? AND status = 'borrowed'
    ");
    $stmtCheckBorrow->bind_param("ii", $user_id, $book_id);
    $stmtCheckBorrow->execute();
    $alreadyBorrowed = $stmtCheckBorrow->get_result()->fetch_assoc()['cnt'] ?? 0;
    $stmtCheckBorrow->close();

    if ($alreadyBorrowed > 0) {
        throw new Exception("You already borrowed '{$book['title']}'. Please return it first.");
    }

    // Determine due date
    if ($custom_due_date) {
        $due_date = date('Y-m-d', strtotime($custom_due_date));
    } else {
        $due_date = date('Y-m-d', strtotime('+7 days'));
    }

    $stmtInsert = $mysqli->prepare("
        INSERT INTO transactions (user_id, book_id, status, borrow_date, due_date) 
        VALUES (?, ?, 'borrowed', NOW(), ?)
    ");
    $stmtInsert->bind_param("iis", $user_id, $book_id, $due_date);
    $stmtInsert->execute();
    $stmtInsert->close();

    $stmtUpdate = $mysqli->prepare("UPDATE books SET copies = copies - 1 WHERE id = ?");
    $stmtUpdate->bind_param("i", $book_id);
    $stmtUpdate->execute();
    $stmtUpdate->close();

    updateBookStatus($mysqli, $book_id);

    $mysqli->commit();

    $_SESSION['message'] = "Successfully borrowed '{$book['title']}'. Due date: $due_date. Remaining copies: " . ($book['copies'] - 1);
    header("Location: user_dashboard.php");
    exit;

} catch (Exception $e) {
    $mysqli->rollback();
    $_SESSION['message'] = "Error: " . $e->getMessage();
    header("Location: user_dashboard.php");
    exit;
}
?>
