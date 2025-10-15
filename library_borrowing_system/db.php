<?php
// db.php — handles database connection and helper functions

// ✅ Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ✅ Database connection
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'library_db';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($mysqli->connect_errno) {
    error_log("Database connection failed: " . $mysqli->connect_error);
    die("Database connection failed.");
}

$mysqli->set_charset('utf8mb4');

// ✅ Helper: safely fetch input values
if (!function_exists('safe_input')) {
    function safe_input(string $key, $default = null) {
        if (isset($_POST[$key])) {
            return trim($_POST[$key]);
        }
        if (isset($_GET[$key])) {
            return trim($_GET[$key]);
        }
        return $default;
    }
}
?>
