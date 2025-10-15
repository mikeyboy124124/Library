<?php
require_once 'db.php';
require_once 'Library.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

// Delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = intval($_POST['delete_id']);
    if ($deleteId === intval($_SESSION['user']['id'])) {
        $_SESSION['message'] = "You cannot delete your own account.";
    } else {
        $mysqli->begin_transaction();
        try {
            $stmtCheck = $mysqli->prepare("SELECT username FROM users WHERE id = ?");
            $stmtCheck->bind_param("i", $deleteId);
            $stmtCheck->execute();
            $userCheck = $stmtCheck->get_result()->fetch_assoc();
            if (!$userCheck) throw new Exception("User not found.");

            $stmtDelete = $mysqli->prepare("DELETE FROM users WHERE id = ?");
            $stmtDelete->bind_param("i", $deleteId);
            $stmtDelete->execute();

            $mysqli->commit();
            $_SESSION['message'] = "User '{$userCheck['username']}' deleted successfully.";
        } catch (Exception $e) {
            $mysqli->rollback();
            $_SESSION['message'] = "Error deleting user: " . $e->getMessage();
        }
    }
    header("Location: admin_dashboard.php#users");
    exit;
}

// Clear transaction history
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_history'])) {
    $mysqli->query("CREATE TABLE IF NOT EXISTS transactions_archive LIKE transactions");
    $mysqli->query("INSERT INTO transactions_archive SELECT * FROM transactions WHERE status = 'returned'");
    $mysqli->query("DELETE FROM transactions WHERE status = 'returned'");
    $_SESSION['message'] = "Returned transactions successfully archived and cleared!";
    header("Location: admin_dashboard.php#transactions");
    exit;
}

$lib = new Library($mysqli);
$user = $_SESSION['user'];

$totalBooks = $mysqli->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$totalUsers = $mysqli->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$borrowedBooks = $mysqli->query("SELECT COUNT(*) as total FROM transactions WHERE status='borrowed'")->fetch_assoc()['total'];
$overdueBooks = $mysqli->query("SELECT COUNT(*) as total FROM transactions WHERE status='borrowed' AND due_date < NOW()")->fetch_assoc()['total'];

$search = trim($_GET['search'] ?? '');
$books = $lib->getBooks($search, false);

$transactions = $mysqli->query("
    SELECT t.id, t.status, t.date_borrowed, t.due_date, t.date_returned,
           b.title AS book_title,
           u.username
    FROM transactions t
    LEFT JOIN books b ON t.book_id = b.id
    LEFT JOIN users u ON t.borrower_id = u.id
    ORDER BY t.date_borrowed DESC
");

$usersResult = $mysqli->query("SELECT * FROM users ORDER BY username ASC");

$reservations = $mysqli->query("
    SELECT r.id AS reservation_id, r.status, r.reservation_date,
           b.title AS book_title,
           u.username
    FROM reservations r
    LEFT JOIN books b ON r.book_id = b.id
    LEFT JOIN users u ON r.user_id = u.id
    ORDER BY r.reservation_date DESC
");
if (!$reservations) die("Reservations query failed: " . $mysqli->error);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #e0e7ff, #f4f6ff); min-height: 100vh; }
.sidebar { background: #1e3a8a; color: white; min-height: 100vh; width: 250px; padding: 25px 15px; position: fixed; transition: width 0.3s; }
.sidebar h3 { text-align:center; margin-bottom:25px; }
.sidebar a { color:white; display:flex; align-items:center; padding:12px 15px; margin-bottom:5px; border-radius:8px; transition:0.3s; text-decoration:none; }
.sidebar a i { margin-right:10px; }
.sidebar a.active, .sidebar a:hover { background:#2563eb; }
.content { margin-left: 260px; padding:30px; transition:margin-left 0.3s; }
.stats-card { border-radius:12px; padding:25px; text-align:center; color:white; transition:0.3s; }
.stats-card i { font-size:32px; margin-bottom:10px; }
.stats-card:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }
.bg-primary-gradient { background: linear-gradient(135deg,#1e3a8a,#2563eb); }
.bg-success-gradient { background: linear-gradient(135deg,#16a34a,#22c55e); }
.bg-warning-gradient { background: linear-gradient(135deg,#facc15,#fbbf24); color:#000; }
.bg-danger-gradient { background: linear-gradient(135deg,#dc2626,#f87171); }
.card-book { position: relative; border-radius:12px; overflow:hidden; transition:0.3s; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
.card-book:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }
.card-book img { width:100%; height:220px; object-fit:cover; }
.card-body-overlay { position:absolute; bottom:0; left:0; right:0; background:rgba(0,0,0,0.65); color:#fff; padding:10px; opacity:0; transition:0.3s; display:flex; justify-content:space-between; flex-direction:column; }
.card-book:hover .card-body-overlay { opacity:1; }
.table thead { background:#2563eb; color:white; }
.table tbody tr:hover { background:#e0e7ff; }
@media(max-width:768px){ .sidebar{ width:60px; } .sidebar a span{ display:none; } .content{ margin-left:70px; padding:15px; } }
</style>
</head>
<body>
<div class="d-flex">
    <div class="sidebar">
        <h3><i class="fas fa-book"></i> Library</h3>
        <a href="#dashboard" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
        <a href="#books"><i class="fas fa-book-open"></i> <span>Books</span></a>
        <a href="#users"><i class="fas fa-users"></i> <span>Users</span></a>
        <a href="#transactions"><i class="fas fa-list"></i> <span>Transactions</span></a>
        <a href="#reports"><i class="fas fa-chart-bar"></i> <span>Reports</span></a>
        <a href="#reservations"><i class="fas fa-bookmark"></i> <span>Reservations</span></a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <div class="content flex-fill">
        <!-- Dashboard Stats -->
        <h2 id="dashboard">Welcome, <?= htmlspecialchars($user['username']); ?>!</h2>
        <hr>
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="stats-card bg-primary-gradient">
                    <i class="fas fa-book"></i>
                    <h4>Total Books</h4>
                    <p style="font-size:24px;"><?= $totalBooks; ?></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card bg-success-gradient">
                    <i class="fas fa-users"></i>
                    <h4>Total Users</h4>
                    <p style="font-size:24px;"><?= $totalUsers; ?></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card bg-warning-gradient">
                    <i class="fas fa-book-reader"></i>
                    <h4>Borrowed Books</h4>
                    <p style="font-size:24px;"><?= $borrowedBooks; ?></p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stats-card bg-danger-gradient">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h4>Overdue Books</h4>
                    <p style="font-size:24px;"><?= $overdueBooks; ?></p>
                </div>
            </div>
        </div>

        <!-- Books Section -->
        <h3 id="books">📚 Manage Books</h3>
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" value="<?= htmlspecialchars($search); ?>" class="form-control" placeholder="Search books by title or author">
                <button class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>
        <a href="add_book.php" class="btn btn-success mb-3"><i class="fas fa-plus"></i> Add New Book</a>
        <div class="row">
            <?php while($b = $books->fetch_assoc()): ?>
            <div class="col-md-3 mb-4">
                <div class="card card-book">
                    <img src="<?= htmlspecialchars($b['cover_image'] ?? 'https://via.placeholder.com/300x180?text=No+Cover'); ?>" alt="<?= htmlspecialchars($b['title']); ?>">
                    <div class="card-body-overlay">
                        <div>
                            <h5><?= htmlspecialchars($b['title']); ?></h5>
                            <p><?= htmlspecialchars($b['author']); ?></p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="edit_book.php?id=<?= $b['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                            <a href="delete_book.php?id=<?= $b['id']; ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Users Section -->
        <hr>
        <h3 id="users">👥 Manage Users</h3>
        <input type="text" id="userSearch" class="form-control mb-3" placeholder="Search by username, email, course, or address">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" id="usersTable">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Course</th><th>Year</th><th>Address</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = $usersResult->fetch_assoc()):
                        $roleColor = match($u['role']) {
                            'admin' => 'danger',
                            'user'  => 'primary',
                            default => 'secondary'
                        };
                    ?>
                    <tr>
                        <td><?= intval($u['id']); ?></td>
                        <td><?= htmlspecialchars($u['username']); ?></td>
                        <td><?= htmlspecialchars($u['email'] ?? '-'); ?></td>
                        <td><span class="badge bg-<?= $roleColor ?>"><?= ucfirst(htmlspecialchars($u['role'])); ?></span></td>
                        <td><?= htmlspecialchars($u['course'] ?? '-'); ?></td>
                        <td><?= htmlspecialchars($u['year'] ?? '-'); ?></td>
                        <td><?= htmlspecialchars($u['address'] ?? '-'); ?></td>
                        <td>
                            <a href="edit_user.php?id=<?= intval($u['id']); ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form method="post" style="display:inline" onsubmit="return confirm('Are you sure?');">
                                <input type="hidden" name="delete_id" value="<?= intval($u['id']); ?>">
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Users Search Script -->
        <script>
        document.getElementById('userSearch').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#usersTable tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
        </script>

        <!-- Transactions Section -->
        <hr>
        <h3 id="transactions">📖 Transaction Logs</h3>
<div class="d-flex justify-content-between mb-3">
    <input type="text" id="transactionSearch" class="form-control w-75" placeholder="Search by user or book">
    <button class="btn btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#clearHistoryModal">
        <i class="fas fa-trash-alt"></i> Clear History
    </button>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover align-middle" id="transactionsTable">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>User</th><th>Book</th><th>Status</th><th>Date Borrowed</th><th>Due Date</th><th>Date Returned</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $transactions = $mysqli->query("
                SELECT t.id, t.status, t.date_borrowed, t.due_date, t.date_returned,
                       b.title AS book_title,
                       COALESCE(u.username, '-') AS borrower_name
                FROM transactions t
                LEFT JOIN books b ON t.book_id = b.id
                LEFT JOIN users u ON t.borrower_id = u.id
                ORDER BY t.date_borrowed DESC
            ");

            while($t = $transactions->fetch_assoc()):
                $rowClass = '';
                if ($t['status'] === 'overdue') $rowClass='table-danger';
                elseif ($t['status'] === 'borrowed') $rowClass='table-warning';
                elseif ($t['status']==='returned') $rowClass='table-success';
            ?>
            <tr class="<?= $rowClass ?>">
                <td><?= intval($t['id']); ?></td>
                <td><?= htmlspecialchars($t['borrower_name']); ?></td>
                <td><?= htmlspecialchars($t['book_title']); ?></td>
                <td>
                    <?php $statusColor = match($t['status']) {
                        'borrowed'=>'warning','returned'=>'success','overdue'=>'danger',default=>'secondary'
                    }; ?>
                    <span class="badge bg-<?= $statusColor ?>"><?= ucfirst($t['status']); ?></span>
                </td>
                <td><?= htmlspecialchars($t['date_borrowed']); ?></td>
                <td><?= htmlspecialchars($t['due_date']); ?></td>
                <td><?= !empty($t['date_returned']) ? htmlspecialchars($t['date_returned']) : '-'; ?></td>
                <td>
                    <?php if($t['status']==='borrowed'): ?>
                        <form method="post" style="display:inline">
                            <button class="btn btn-sm btn-primary" name="return_id" value="<?= intval($t['id']); ?>">Return</button>
                        </form>
                    <?php else: ?> - <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script>
document.getElementById('transactionSearch').addEventListener('input', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('#transactionsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
});
</script>


        <!-- Transactions Search Script -->
        <script>
        document.getElementById('transactionSearch').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#transactionsTable tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
        </script>

        <!-- Clear History Modal -->
        <div class="modal fade" id="clearHistoryModal" tabindex="-1" aria-labelledby="clearHistoryModalLabel" aria-hidden="true">
          <div class="modal-dialog">
            <form method="post">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="clearHistoryModalLabel">Confirm Clear History</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                  Are you sure you want to clear all <strong>returned</strong> borrowed books history? This action cannot be undone.
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" name="clear_history" class="btn btn-danger">Yes, Clear History</button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <!-- Reservations Section -->
        <hr>
        <h3 id="reservations">📌 Reservation Logs</h3>
        <div class="d-flex justify-content-between mb-3">
            <input type="text" id="reservationSearch" class="form-control w-75" placeholder="Search by user or book">
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle" id="reservationsTable">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>User</th><th>Book</th><th>Status</th><th>Reservation Date</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = $reservations->fetch_assoc()): 
                        $statusColor = match($r['status']) {
                            'active' => 'warning',
                            'cancelled' => 'danger',
                            default => 'secondary'
                        };
                    ?>
                    <tr>
                        <td><?= intval($r['reservation_id']); ?></td>
                        <td><?= htmlspecialchars($r['username']); ?></td>
                        <td><?= htmlspecialchars($r['book_title']); ?></td>
                        <td><span class="badge bg-<?= $statusColor ?>"><?= ucfirst($r['status']); ?></span></td>
                        <td><?= htmlspecialchars($r['reservation_date']); ?></td>
                        <td>
                            <?php if($r['status']=='active'): ?>
                            <form method="post" action="admin_cancel_reservation.php" style="display:inline">
                                <input type="hidden" name="reservation_id" value="<?= intval($r['reservation_id']); ?>">
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Cancel this reservation?')">Cancel</button>
                            </form>
                            <?php else: ?> - <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Reservation Search Script -->
        <script>
        document.getElementById('reservationSearch').addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            document.querySelectorAll('#reservationsTable tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        });
        </script>

        <!-- Reports Section -->
        <hr>
<hr>
<hr>
<h3 id="reports">📊 Reports</h3>

<?php
// Top 5 Most Borrowed Books
$mostBorrowedBooks = $mysqli->query("
    SELECT b.title, COUNT(t.id) AS borrow_count
    FROM transactions t
    JOIN books b ON t.book_id = b.id
    GROUP BY t.book_id
    ORDER BY borrow_count DESC
    LIMIT 5
");

// Top 5 Active Users
$activeUsers = $mysqli->query("
    SELECT u.username, COUNT(t.id) AS borrow_count
    FROM transactions t
    JOIN users u ON t.borrower_id = u.id
    GROUP BY t.borrower_id
    ORDER BY borrow_count DESC
    LIMIT 5
");

// Overdue Books Count
$overdueBooksCount = $mysqli->query("
    SELECT COUNT(*) AS total_overdue
    FROM transactions
    WHERE status='borrowed' AND due_date < NOW()
")->fetch_assoc()['total_overdue'];
?>

<div class="row">
    <!-- Most Borrowed Books -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h5 class="card-title">📚 Most Borrowed Books</h5>
            <ul class="list-group list-group-flush">
                <?php while($book = $mostBorrowedBooks->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($book['title']); ?>
                        <span class="badge bg-primary rounded-pill"><?= intval($book['borrow_count']); ?></span>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <!-- Active Users -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3">
            <h5 class="card-title">👤 Active Users</h5>
            <ul class="list-group list-group-flush">
                <?php while($user = $activeUsers->fetch_assoc()): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?= htmlspecialchars($user['username']); ?>
                        <span class="badge bg-success rounded-pill"><?= intval($user['borrow_count']); ?> Borrows</span>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>

    <!-- Overdue Books -->
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm p-3 text-center">
            <h5 class="card-title">⚠️ Overdue Books</h5>
            <p class="display-6"><?= intval($overdueBooksCount); ?></p>
            <p class="mb-0">Books currently overdue</p>
        </div>
    </div>
</div>

<?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-info alert-dismissible fade show mt-3 shadow-sm" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        <?= htmlspecialchars($_SESSION['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>



    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
