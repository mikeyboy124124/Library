<?php
require_once 'db.php';

function logoutUser($redirect = 'login.php') {
    // Start session safely
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Optional: Log the logout time and user info (if user was logged in)
    if (!empty($_SESSION['user'])) {
        $userId = intval($_SESSION['user']['id']);
        $logoutTime = date('Y-m-d H:i:s');
        // Example logging: uncomment if you have a logs table
        // $mysqli->query("INSERT INTO user_logs (user_id, action, time) VALUES ($userId, 'logout', '$logoutTime')");
    }

    // Regenerate session ID for security
    session_regenerate_id(true);

    // Clear all session variables
    $_SESSION = [];

    // Destroy session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Destroy the session
    session_destroy();

    // Start a new session to store flash message
    session_start();
    $_SESSION['flash_msg'] = [
        'type' => 'success',
        'text' => '✅ You have been successfully logged out.'
    ];

    // Redirect to login page immediately
    header("Location: $redirect");
    exit;
}

// Call the logout function
logoutUser();
?>
