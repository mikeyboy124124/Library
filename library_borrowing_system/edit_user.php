<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Only admin can access
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$admin = $_SESSION['user'];
$userId = intval($_GET['id'] ?? 0);

if ($userId <= 0) {
    $_SESSION['message'] = "Invalid user ID.";
    header("Location: admin_dashboard.php#users");
    exit;
}

// Fetch user data
$stmt = $mysqli->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    $_SESSION['message'] = "User not found.";
    header("Location: admin_dashboard.php#users");
    exit;
}

// Handle form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? ''); // Added email
    $role     = $_POST['role'] ?? 'user';
    $password = trim($_POST['password'] ?? '');

    // Validation
    if ($username === '') {
        $error = "Username cannot be empty.";
    } elseif ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!in_array($role, ['user', 'admin'])) {
        $error = "Invalid role selected.";
    } elseif ($userId === intval($admin['id']) && $role !== 'admin') {
        $error = "You cannot downgrade your own role.";
    }

    if (!$error) {
        $mysqli->begin_transaction();
        try {
            if ($password !== '') {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $stmtUpdate = $mysqli->prepare("UPDATE users SET username = ?, email = ?, role = ?, password = ? WHERE id = ?");
                $stmtUpdate->bind_param("ssssi", $username, $email, $role, $passwordHash, $userId);
            } else {
                $stmtUpdate = $mysqli->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
                $stmtUpdate->bind_param("sssi", $username, $email, $role, $userId);
            }

            if (!$stmtUpdate->execute()) {
                throw new Exception("Database error: " . $mysqli->error);
            }

            $mysqli->commit();
            $_SESSION['message'] = "User '{$username}' updated successfully.";
            header("Location: admin_dashboard.php#users");
            exit;

        } catch (Exception $e) {
            $mysqli->rollback();
            $error = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #e0e7ff, #f4f6ff);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background-image: url('https://www.transparenttextures.com/patterns/diagmonds-light.png');
}
.card {
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    overflow: hidden;
    background: #fff;
}
.card-header {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: #fff;
    font-weight: 600;
    border-radius: 12px 12px 0 0;
}
.btn-primary {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    border: none;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb, #1e3a8a);
}
</style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center">
                    Edit User
                </div>
                <div class="card-body">
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="user" <?= $user['role']=='user'?'selected':''; ?>>User</option>
                                <option value="admin" <?= $user['role']=='admin'?'selected':''; ?>>Admin</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password <small class="text-muted">(leave blank to keep current)</small></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Update User</button>
                            <a href="admin_dashboard.php#users" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
