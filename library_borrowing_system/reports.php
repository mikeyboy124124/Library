<?php
require_once 'db.php';
if (empty($_SESSION['user'])) { 
    header('Location: login.php'); 
    exit; 
}

// Fetch borrowed transactions
$borrowed = []; 
$res = $mysqli->query("
    SELECT t.*, b.title, br.name 
    FROM transactions t 
    JOIN books b ON b.id=t.book_id 
    JOIN borrowers br ON br.id=t.borrower_id 
    WHERE t.status='borrowed'
");
if ($res) {
    while ($r = $res->fetch_assoc()) {
        $borrowed[] = $r;
    }
}

include 'inc_header.php';
?>

<div class="card borrowed-card">
    <h1>📊 Borrowed Reports</h1>
    <p class="text-muted">Total Borrowed Books: <?= count($borrowed); ?></p>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Book</th>
                    <th>Borrower</th>
                    <th>Borrowed Date</th>
                    <th>Due Date</th>
                    <th>Days Left</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($borrowed as $b): 
                    $borrowDate = new DateTime($b['borrow_date']);
                    $dueDate = new DateTime($b['due_date']);
                    $daysLeft = (new DateTime())->diff($dueDate)->format("%r%a"); // negative if overdue
                    $isOverdue = $daysLeft < 0;
                    $isDueSoon = $daysLeft >= 0 && $daysLeft <= 3;
                ?>
                <tr class="<?= $isOverdue ? 'table-danger' : ($isDueSoon ? 'table-warning' : ''); ?>">
                    <td><?= htmlspecialchars($b['title']); ?></td>
                    <td><?= htmlspecialchars($b['name']); ?></td>
                    <td><?= $borrowDate->format('M d, Y'); ?></td>
                    <td><?= $dueDate->format('M d, Y'); ?></td>
                    <td>
                        <?php if($isOverdue): ?>
                            <span class="badge bg-danger"><?= abs($daysLeft) ?> day<?= abs($daysLeft) > 1 ? 's' : ''; ?> overdue</span>
                        <?php elseif($isDueSoon): ?>
                            <span class="badge bg-warning"><?= $daysLeft ?> day<?= $daysLeft > 1 ? 's' : ''; ?> left</span>
                        <?php else: ?>
                            <span class="badge bg-success"><?= $daysLeft ?> day<?= $daysLeft > 1 ? 's' : ''; ?> left</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($borrowed)): ?>
                    <tr><td colspan="5" class="text-center text-muted">No borrowed books found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.borrowed-card {
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    background-color: #fff;
    margin-top: 20px;
}

.table-hover tbody tr:hover {
    background-color: #f9f9f9;
}

.badge {
    font-size: 0.85rem;
    padding: 0.35em 0.6em;
}

.table-danger {
    background-color: #f8d7da !important;
}

.table-warning {
    background-color: #fff3cd !important;
}

.table-success {
    background-color: #d4edda !important;
}

.text-muted {
    font-size: 0.9rem;
}
</style>

<?php include 'inc_footer.php'; ?>
