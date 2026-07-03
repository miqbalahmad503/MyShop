<?php
// user/user_auth.php
// User Authentication Middleware

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    // Absolute path – works from any folder
    header("Location: /ecommerce/login.php?error=please_login");
    exit();
}

require_once "../config.php";

// Verify user exists
$user_id = (int)$_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1");

if (!$stmt) {
    session_destroy();
    header("Location: /ecommerce/login.php?error=database_error");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if (!$user) {
    session_destroy();
    header("Location: /ecommerce/login.php?error=user_not_found");
    exit();
}

// Set user variables
$user_id    = (int)$user['id'];
$user_name  = $user['name'];
$user_email = $user['email'];
$user_role  = $user['role'];

// Regenerate session periodically
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
?>