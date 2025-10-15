<?php
require_once 'db.php';

// Start session safely
if (session_status() === PHP_SESSION_NONE) session_start();

// Redirect if not logged in
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';
$mysqli->begin_transaction();

// Utility function to adjust book copies
function adjustBookCopies($mysqli, $book_id, $delta) {
    $stmt = $mysqli->prepare("UPDATE books SET copies = copies + ? WHERE id = ?");
    $stmt->bind_param('ii', $delta, $book_id);
    return $stmt->execute();
}

// Borrow book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow'])) {
    $borrower_id = intval($_POST['borrower_id']);
    $book_id = intval($_POST['book_id']);
    $due_date = $_POST['due_date'] ?? null;
    $borrow_date = date('Y-m-d');

    if ($borrower_id && $book_id && $due_date) {
        $stmt = $mysqli->prepare('SELECT copies FROM books WHERE id = ?');
        $stmt->bind_param('i', $book_id);
        $stmt->execute();
        $book = $stmt->get_result()->fetch_assoc();

        if (intval($book['copies'] ?? 0) < 1) {
            $error = 'No copies available.';
        } else {
            $stmt2 = $mysqli->prepare('INSERT INTO transactions (borrower_id, book_id, borrow_date, due_date, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
            $status = 'borrowed';
            $stmt2->bind_param('iisss', $borrower_id, $book_id, $borrow_date, $due_date, $status);

            if ($stmt2->execute() && adjustBookCopies($mysqli, $book_id, -1)) {
                $mysqli->commit();
                $success = 'Book borrowed successfully!';
            } else {
                $mysqli->rollback();
                $error = 'Failed to borrow the book.';
            }
        }
    } else {
        $error = 'All fields are required.';
    }
}

// Return book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_id'])) {
    $transaction_id = intval($_POST['return_id']);

    $stmt = $mysqli->prepare('UPDATE transactions SET status = ?, returned_at = NOW() WHERE id = ? AND status = ?');
    $status_returned = 'returned';
    $status_borrowed = 'borrowed';
    $stmt->bind_param('sis', $status_returned, $transaction_id, $status_borrowed);

    if ($stmt->execute() && $stmt->affected_rows) {
        $book_id = $mysqli->query("SELECT book_id FROM transactions WHERE id = $transaction_id")->fetch_assoc()['book_id'] ?? null;
        if ($book_id && adjustBookCopies($mysqli, $book_id, 1)) {
            $mysqli->commit();
            $success = 'Book returned successfully!';
        } else {
            $mysqli->rollback();
            $error = 'Failed to return the book.';
        }
    } else {
        $mysqli->rollback();
        $error = 'Invalid transaction or already returned.';
    }
}

// Fetch transactions
$transactions = [];
$res = $mysqli->query('
    SELECT t.id, b.title, br.name AS borrower, t.borrow_date, t.due_date, t.status 
    FROM transactions t 
    JOIN books b ON b.id = t.book_id 
    JOIN borrowers br ON br.id = t.borrower_id 
    ORDER BY t.created_at DESC
');
while ($row = $res->fetch_assoc()) $transactions[] = $row;

// Fetch books and borrowers
$books = $mysqli->query('SELECT id, title FROM books')->fetch_all(MYSQLI_ASSOC);
$borrowers = $mysqli->query('SELECT id, name FROM borrowers')->fetch_all(MYSQLI_ASSOC);

include 'inc_header.php';
?>

<div class="card">
  <h1>Transactions</h1>

  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php elseif ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>

  <form method="post" class="row">
    <select name="borrower_id" required>
      <option value="">Select Borrower</option>
      <?php foreach($borrowers as $b): ?>
        <option value="<?= intval($b['id']) ?>"><?= htmlspecialchars($b['name']) ?></option>
      <?php endforeach; ?>
    </select>

    <select name="book_id" required>
      <option value="">Select Book</option>
      <?php foreach($books as $b): ?>
        <option value="<?= intval($b['id']) ?>"><?= htmlspecialchars($b['title']) ?></option>
      <?php endforeach; ?>
    </select>

    <input name="due_date" type="date" required>
    <button class="btn" name="borrow">Borrow</button>
  </form>

  <table class="card">
    <thead>
      <tr>
        <th>Book</th>
        <th>Borrower</th>
        <th>Borrowed</th>
        <th>Due</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($transactions as $t): ?>
        <tr>
          <td><?= htmlspecialchars($t['title']) ?></td>
          <td><?= htmlspecialchars($t['borrower']) ?></td>
          <td><?= htmlspecialchars($t['borrow_date']) ?></td>
          <td><?= htmlspecialchars($t['due_date']) ?></td>
          <td><?= htmlspecialchars($t['status']) ?></td>
          <td>
            <?php if ($t['status'] === 'borrowed'): ?>
              <form method="post" style="display:inline">
                <button class="btn small" name="return_id" value="<?= intval($t['id']) ?>">Return</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php include 'inc_footer.php'; ?>
