<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$user = $_SESSION['user'] ?? null;
$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        // Example: Send email to admin (update to your real library email)
        $to = "info@library.com"; 
        $subject = "New Message from $name";
        $body = "From: $name\nEmail: $email\n\nMessage:\n$message";
        $headers = "From: $email";

        if (mail($to, $subject, $body, $headers)) {
            $success = "Your message has been sent successfully! 📬";
        } else {
            $error = "Sorry, there was a problem sending your message.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us | The Grand Library</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* ===== BASE ===== */
body {
    font-family: 'Poppins', sans-serif;
    background: #fdfcf8;
    margin: 0;
    color: #2b1b0f;
}
header {
    background: linear-gradient(90deg, #5e4b2a, #b38b59);
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 { margin: 0; font-size: 1.8em; }
nav a {
    color: white;
    margin-left: 20px;
    text-decoration: none;
    font-weight: 500;
}
nav a:hover { text-decoration: underline; }

/* ===== CONTACT FORM ===== */
.contact-section {
    max-width: 700px;
    margin: 50px auto;
    background: linear-gradient(145deg, #fffdf7, #f6f2e8);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
}
.contact-section h2 {
    color: #5e4b2a;
    margin-bottom: 10px;
}
.contact-section p {
    color: #6a5842;
    font-size: 1em;
    margin-bottom: 30px;
}
form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}
input, textarea {
    padding: 12px 15px;
    border-radius: 10px;
    border: 1px solid #cbbfa6;
    font-size: 1em;
    resize: none;
}
button {
    background: #b38b59;
    color: white;
    border: none;
    padding: 12px;
    border-radius: 10px;
    font-size: 1em;
    cursor: pointer;
    transition: background 0.3s;
}
button:hover { background: #8c6a3f; }

/* ===== MESSAGES ===== */
.alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
}
.alert.success {
    background: #d4edda;
    color: #155724;
}
.alert.error {
    background: #f8d7da;
    color: #721c24;
}

/* ===== FOOTER ===== */
footer {
    background: linear-gradient(90deg, #5e4b2a, #b38b59);
    color: white;
    text-align: center;
    padding: 20px;
    font-size: 0.9em;
    margin-top: 40px;
}
</style>
</head>
<body>

<header>
    <h1><i class="fa-solid fa-envelope"></i> Contact Us</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="catalog.php">Catalog</a>
        <?php if($user): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
        <a href="contact.php" style="text-decoration:underline;">Contact</a>
    </nav>
</header>

<section class="contact-section">
    <h2><i class="fa-solid fa-comments"></i> Get in Touch</h2>
    <p>Have a question or suggestion? We'd love to hear from you!</p>

    <?php if($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php elseif($error): ?>
        <div class="alert error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Your Name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
        <input type="email" name="email" placeholder="Your Email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
        <textarea name="message" rows="5" placeholder="Your Message..." required></textarea>
        <button type="submit"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
    </form>
</section>

<footer>
    <p><i class="fa-solid fa-location-dot"></i> 123 Library St., City | 
       <i class="fa-solid fa-envelope"></i> info@library.com | 
       <i class="fa-solid fa-phone"></i> 123-456-7890</p>
    <p>&copy; <?= date('Y') ?> The Grand Library. All rights reserved.</p>
</footer>

</body>
</html>
