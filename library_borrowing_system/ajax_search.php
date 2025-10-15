<?php
require_once 'db.php';

$query = trim($_GET['q'] ?? '');
if(!$query) {
    echo '';
    exit;
}

// Prepare statement to prevent SQL injection
$stmt = $mysqli->prepare("SELECT id, title, author, cover_image FROM books WHERE title LIKE ? OR author LIKE ? LIMIT 5");
$likeQuery = "%$query%";
$stmt->bind_param('ss', $likeQuery, $likeQuery);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    echo '<div class="featured">';
    while($book = $result->fetch_assoc()) {
        $cover = htmlspecialchars($book['cover_image'] ?: 'https://via.placeholder.com/180x250');
        $title = htmlspecialchars($book['title']);
        $author = htmlspecialchars($book['author']);
        echo <<<HTML
        <div class="book-card">
            <img src="$cover" alt="$title">
            <h3>$title</h3>
            <p>$author</p>
        </div>
        HTML;
    }
    echo '</div>';
} else {
    echo '<p style="text-align:center; color:#555;">No books found.</p>';
}
