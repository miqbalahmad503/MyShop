<?php
// change_admin_password.php
// Run this once in browser, then DELETE the file immediately!

$new_password = 'admin';   // <-- CHANGE THIS to your new password
$admin_email  = 'admin@myshop.com';     // <-- CHANGE THIS if your admin email is different

require_once 'config.php';

$hash = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
mysqli_stmt_bind_param($stmt, "ss", $hash, $admin_email);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) > 0) {
    echo "✅ Admin password updated successfully!<br>";
    echo "Now <strong>DELETE</strong> this file (change_admin_password.php) immediately!";
} else {
    echo "❌ No admin user found with email: " . htmlspecialchars($admin_email);
}

mysqli_stmt_close($stmt);
?>