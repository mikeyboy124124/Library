<?php
require_once 'db.php';
if (empty($_SESSION['user'])) { 
    header('Location: login.php'); 
    exit; 
}

// Fetch overdue transactions
$overdue = []; 
$res = $mysqli->query("
    SELECT t.*, b.title, br.name 
    FROM transactions t 
    JOIN books b ON b.id=t.book_id 
    JOIN borrowers br ON br.id=t.borrower_id 
    WHERE t.status='borrowed' AND t.due_date < CURDATE()
");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $overdue[] = $r;
    }
}

include 'inc_header.php';
?>

<div class="card overdue-card">
    <h1>📌 Overdue Books</h1>
    <p class="text-muted">Total Overdue: <?= count($overdue); ?></p>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Book</th>
                    <th>Borrower</th>
                    <th>Due Date</th>
                    <th>Days Late</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($overdue as $o): 
                    $dueDate = new DateTime($o['due_date']);
                    $late = (new DateTime())->diff($dueDate)->days;
                    $isSeverelyLate = $late > 14; // highlight if overdue more than 2 weeks
                ?>
                <tr class="<?= $isSeverelyLate ? 'table-danger' : ''; ?>">
                    <td><?= htmlspecialchars($o['title']); ?></td>
                    <td><?= htmlspecialchars($o['name']); ?></td>
                    <td><?= $dueDate->format('M d, Y'); ?></td>
                    <td class="<?= $isSeverelyLate ? 'text-danger fw-bold' : ''; ?>"><?= $late ?> day<?= $late > 1 ? 's' : ''; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($overdue)): ?>
                    <tr><td colspan="4" class="text-center text-muted">No overdue books found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.overdue-card {
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    background-color: #fff;
    margin-top: 20px;
}

.table-hover tbody tr:hover {
    background-color: #f9f9f9;
}

.table-danger {
    background-color: #f8d7da !important;
}

.text-danger {
    color: #dc3545 !important;
}

.fw-bold {
    font-weight: 600;
}

@media (max-width: 576px) {
    .overdue-card h1 {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'inc_footer.php'; ?>
