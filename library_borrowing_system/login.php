<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Redirect if already logged in
if (isset($_SESSION['user'])) {
    $role = $_SESSION['user']['role'];
    header($role === 'admin' ? 'Location: admin_dashboard.php' : 'Location: user_dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login && $password) {
        $stmt = $mysqli->prepare('SELECT id, username, email, password, role, course, year, address FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->bind_param('ss', $login, $login);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($user = $res->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'course' => $user['course'] ?? '',
                    'year' => $user['year'] ?? '',
                    'address' => $user['address'] ?? ''
                ];
                header($user['role'] === 'admin' ? 'Location: admin_dashboard.php' : 'Location: user_dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials.';
            }
        } else {
            $error = 'Invalid credentials.';
        }
    } else {
        $error = 'Enter username/email & password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root {
  --primary-color: #004aad;
  --accent-color: #ffd700;
  --light-bg: #f9fbfd;
}

body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
              url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1350&q=80') no-repeat center/cover;
  color: #333;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* HEADER (matches homepage) */
header {
  background: rgba(0, 0, 0, 0.6);
  color: white;
  padding: 20px 60px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  backdrop-filter: blur(10px);
}
header h1 {
  font-size: 26px;
  font-weight: 700;
}
header nav a {
  color: #ffd700;
  text-decoration: none;
  font-weight: 500;
  margin: 0 12px;
  transition: 0.3s;
}
header nav a:hover {
  color: white;
}

/* LOGIN CARD */
.container {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
}
.card {
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(14px);
  padding: 50px 40px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.4);
  text-align: center;
  width: 100%;
  max-width: 420px;
  animation: fadeIn 0.8s ease forwards;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

h2 {
  color: var(--primary-color);
  font-size: 28px;
  margin-bottom: 25px;
  font-weight: 700;
}

/* FORM STYLES */
.form-group {
  position: relative;
  margin-bottom: 25px;
}
input {
  width: 100%;
  padding: 16px 50px 16px 45px;
  font-size: 16px;
  border-radius: 12px;
  border: 1.5px solid #ccc;
  outline: none;
  background: #fff;
  box-sizing: border-box;
}
input:focus {
  border-color: var(--primary-color);
  box-shadow: 0 0 12px rgba(0,74,173,0.2);
}
label {
  position: absolute;
  left: 45px;
  top: 16px;
  font-size: 15px;
  color: #9ca3af;
  pointer-events: none;
  transition: all 0.3s ease;
}
input:focus + label,
input:not(:placeholder-shown) + label {
  top: -10px;
  left: 40px;
  font-size: 12px;
  background: #fff;
  padding: 0 4px;
  color: var(--primary-color);
}
.form-group i {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #6b7280;
  font-size: 18px;
}
.password-toggle {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
  font-size: 18px;
  color: #6b7280;
}

.btn {
  width: 100%;
  padding: 14px;
  background: linear-gradient(135deg, var(--primary-color), #002b6b);
  border: none;
  border-radius: 10px;
  color: white;
  font-weight: 600;
  cursor: pointer;
  font-size: 16px;
  transition: 0.3s;
}
.btn:hover {
  background: linear-gradient(135deg, #003a8a, #001f5b);
  box-shadow: 0 6px 14px rgba(0,74,173,0.3);
  transform: translateY(-2px);
}

.error-message {
  background: #fee2e2;
  color: #b91c1c;
  padding: 14px;
  border-radius: 10px;
  margin-bottom: 18px;
  font-size: 14px;
}

.extra-links {
  margin-top: 20px;
  font-size: 14px;
}
.extra-links a {
  color: var(--primary-color);
  text-decoration: none;
  font-weight: 500;
}
.extra-links a:hover {
  text-decoration: underline;
}

/* FOOTER */
footer {
  background: rgba(0, 0, 0, 0.8);
  color: white;
  text-align: center;
  padding: 15px;
  font-size: 14px;
}
footer p { margin: 4px 0; }

@media (max-width: 480px) {
  header { flex-direction: column; padding: 15px 20px; text-align: center; }
  .card { padding: 35px 25px; }
}
</style>
</head>
<body>

<header>
  <h1>📚 Grand Library</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="catalog.php">Catalog</a>
    <a href="contact.php">Contact</a>
  </nav>
</header>

<div class="container">
  <div class="card">
    <h2>Welcome Back</h2>

    <?php if (!empty($error)): ?>
      <div class="error-message"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="form-group">
        <i class="fa fa-user"></i>
        <input name="username" placeholder=" " required>
        <label>Username or Email</label>
      </div>

      <div class="form-group">
        <i class="fa fa-lock"></i>
        <input id="password" name="password" type="password" placeholder=" " required>
        <label>Password</label>
        <span class="password-toggle" onclick="togglePassword()">👁️</span>
      </div>

      <button class="btn" type="submit">Login</button>
    </form>

    <div class="extra-links">
      <p>Don’t have an account? <a href="register.php">Register Here</a></p>
    </div>
  </div>
</div>

<footer>
  <p>📍 Address: 123 Library Ave, City</p>
  <p>📧 info@grandlibrary.com | ☎️ 123-456-7890</p>
  <p>&copy; <?= date('Y') ?> The Grand Library. All rights reserved.</p>
</footer>

<script>
function togglePassword() {
  const pw = document.getElementById('password');
  pw.type = pw.type === 'password' ? 'text' : 'password';
}
</script>
</body>
</html>
