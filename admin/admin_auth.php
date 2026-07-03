<?php
// admin/admin_auth.php
// Admin Authentication & Authorization

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1) Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Not logged in → redirect to admin login page
    header("Location: login.php");
    exit();
}

require_once "../config.php";

// 2) Verify user exists in database
$user_id = (int)$_SESSION['user_id'];

$stmt = mysqli_prepare($conn, "SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1");

if (!$stmt) {
    // Database error
    session_destroy();
    header("Location: login.php?error=database_error");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

// 3) Check if user exists
if (!$user) {
    // User deleted or not found
    session_destroy();
    header("Location: login.php?error=user_not_found");
    exit();
}

// 4) Check if user is admin
if ($user['role'] !== 'admin') {
    // Not an admin → log them out and redirect
    session_destroy();
    header("Location: login.php?error=unauthorized");
    exit();
}

// 5) If we reach here → user is verified admin
// Set admin variables for use in pages
$admin_id    = (int)$user['id'];
$admin_name  = $user['name'];
$admin_email = $user['email'];
$admin_role  = $user['role'];

// 6) Regenerate session ID periodically (security)
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) {
    // Regenerate every 5 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// 7) Update last activity time
$_SESSION['last_activity'] = time();

// ============================================
// Admin is authenticated and authorized
// Pages can now use: $admin_id, $admin_name, $admin_email
// ============================================
?>