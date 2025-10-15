<?php
class Library {
    private $db;

    public function __construct(mysqli $mysqli) {
        $this->db = $mysqli;
    }

    // User login
    public function login($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // Fetch books (optionally search)
    public function getBooks($search = '', $availableOnly = true) {
        $sql = "SELECT * FROM books WHERE 1";
        if ($availableOnly) $sql .= " AND copies > 0";
        if ($search) $sql .= " AND (title LIKE ? OR author LIKE ?)";
        $sql .= " ORDER BY title ASC";

        $stmt = $this->db->prepare($sql);

        if ($search) {
            $like = "%$search%";
            $stmt->bind_param('ss', $like, $like);
        }

        $stmt->execute();
        return $stmt->get_result();
    }

    // Fetch transactions (optionally for a single borrower)
    public function getTransactions($borrowerId = null) {
        $sql = "SELECT t.*, b.title AS book_title, u.username
                FROM transactions t
                LEFT JOIN books b ON t.book_id = b.id
                LEFT JOIN users u ON t.borrower_id = u.id
                WHERE 1";

        if ($borrowerId) $sql .= " AND t.borrower_id=?";

        $sql .= " ORDER BY t.date_borrowed DESC"; // use correct column

        $stmt = $this->db->prepare($sql);

        if ($borrowerId) $stmt->bind_param('i', $borrowerId);

        $stmt->execute();
        return $stmt->get_result();
    }

    // Add a new book
    public function addBook($title, $author, $category, $copies) {
        $stmt = $this->db->prepare("INSERT INTO books (title, author, category, copies) VALUES (?,?,?,?)");
        $stmt->bind_param('sssi', $title, $author, $category, $copies);
        return $stmt->execute();
    }

    // Update book
    public function updateBook($id, $title, $author, $category, $copies) {
        $stmt = $this->db->prepare("UPDATE books SET title=?, author=?, category=?, copies=? WHERE id=?");
        $stmt->bind_param('sssii', $title, $author, $category, $copies, $id);
        return $stmt->execute();
    }

    // Delete book
    public function deleteBook($id) {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id=?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    // Borrow a book
    public function borrowBook($borrowerId, $bookId) {
        // Decrease copy
        $stmt = $this->db->prepare("UPDATE books SET copies=copies-1 WHERE id=? AND copies>0");
        $stmt->bind_param('i', $bookId);
        if ($stmt->execute()) {
            // Add transaction
            $stmt2 = $this->db->prepare("INSERT INTO transactions (borrower_id, book_id, action, date_borrowed) VALUES (?,?,?,NOW())");
            $action = 'borrow';
            $stmt2->bind_param('iis', $borrowerId, $bookId, $action);
            return $stmt2->execute();
        }
        return false;
    }

    // Return a book
    public function returnBook($transactionId, $bookId) {
        $stmt = $this->db->prepare("UPDATE transactions SET action='return', date_borrowed=NOW() WHERE id=?");
        $stmt->bind_param('i', $transactionId);
        if ($stmt->execute()) {
            $stmt2 = $this->db->prepare("UPDATE books SET copies=copies+1 WHERE id=?");
            $stmt2->bind_param('i', $bookId);
            return $stmt2->execute();
        }
        return false;
    }
}
