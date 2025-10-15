<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Library System</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="brand">Library</div>
    <nav>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="books.php">Books</a>
      <a href="borrowers.php">Borrowers</a>
      <a href="transactions.php">Transactions</a>
      <a href="reports.php">Reports</a>
    </nav>
  </aside>
  <main class="main">
    <header class="topbar">
      <div>Welcome<?php echo isset($_SESSION['user'])? ' - '.htmlspecialchars($_SESSION['user']['username']): ''; ?></div>
      <div class="top-actions">
        <?php if(isset($_SESSION['user'])): ?>
          <a href="logout.php" class="btn small">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn small">Login</a>
        <?php endif; ?>
      </div>
    </header>
    <section class="content">
