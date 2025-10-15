<?php
require_once 'db.php';

// Start session safely
if (session_status() === PHP_SESSION_NONE) session_start();

// Only allow logged-in users
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {
    header('Location: login.php');
    exit;
}

$transaction_id = intval($_POST['transaction_id'] ?? 0);
$user_id = intval($_SESSION['user']['id']); // the logged-in user

if ($transaction_id <= 0) {
    $_SESSION['message'] = "Invalid transaction.";
    header("Location: user_dashboard.php");
    exit;
}

// Function to update book status based on available copies
function updateBookStatus($mysqli, $book_id) {
    $stmtCheck = $mysqli->prepare("SELECT copies FROM books WHERE id = ?");
    $stmtCheck->bind_param("i", $book_id);
    $stmtCheck->execute();
    $bookData = $stmtCheck->get_result()->fetch_assoc();
    $copies = intval($bookData['copies'] ?? 0);

    $status = $copies > 0 ? 'available' : 'unavailable';

    $stmtUpdate = $mysqli->prepare("UPDATE books SET status = ? WHERE id = ?");
    $stmtUpdate->bind_param("si", $status, $book_id);
    $stmtUpdate->execute();
}

$mysqli->begin_transaction();

try {
    // Step 1: Fetch the transaction and verify ownership
    $stmt = $mysqli->prepare("
        SELECT book_id 
        FROM transactions 
        WHERE id = ? AND user_id = ? AND status = 'borrowed'
        LIMIT 1
    ");
    $stmt->bind_param("ii", $transaction_id, $user_id);
    $stmt->execute();
    $tx = $stmt->get_result()->fetch_assoc();

    if (!$tx) throw new Exception("Transaction not found or already returned.");

    $book_id = intval($tx['book_id']);

    // Step 2: Get book title for feedback
    $stmtBook = $mysqli->prepare("SELECT title FROM books WHERE id = ? LIMIT 1");
    $stmtBook->bind_param("i", $book_id);
    $stmtBook->execute();
    $bookData = $stmtBook->get_result()->fetch_assoc();
    $bookTitle = $bookData['title'] ?? "Book";

    // Step 3: Update transaction to 'returned'
    $stmtUpdateTx = $mysqli->prepare("
        UPDATE transactions 
        SET status = 'returned', date_returned = NOW() 
        WHERE id = ?
    ");
    $stmtUpdateTx->bind_param("i", $transaction_id);
    $stmtUpdateTx->execute();

    // Step 4: Increment book copies
    $stmtUpdateBook = $mysqli->prepare("UPDATE books SET copies = copies + 1 WHERE id = ?");
    $stmtUpdateBook->bind_param("i", $book_id);
    $stmtUpdateBook->execute();

    // Step 5: Update book status
    updateBookStatus($mysqli, $book_id);

    $mysqli->commit();

    $_SESSION['message'] = "Successfully returned '{$bookTitle}'!";
    header("Location: user_dashboard.php");
    exit;

} catch (Exception $e) {
    $mysqli->rollback();
    $_SESSION['message'] = "Error: " . $e->getMessage();
    header("Location: user_dashboard.php");
    exit;
}
?>
