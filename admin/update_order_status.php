<?php
// admin/update_order_status.php
require_once "admin_auth.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: orders.php");
    exit();
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$status = trim($_POST['status'] ?? '');

$allowed_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

if ($order_id <= 0 || !in_array($status, $allowed_statuses)) {
    header("Location: orders.php?error=invalid_data");
    exit();
}

// Get user email before updating
$userQuery = mysqli_prepare($conn,
    "SELECT u.email, u.name FROM orders o 
     JOIN users u ON o.user_id = u.id 
     WHERE o.id = ? LIMIT 1"
);
mysqli_stmt_bind_param($userQuery, "i", $order_id);
mysqli_stmt_execute($userQuery);
$userRes = mysqli_stmt_get_result($userQuery);
$userData = $userRes ? mysqli_fetch_assoc($userRes) : null;
mysqli_stmt_close($userQuery);

// Update status
$stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $status, $order_id);

if (mysqli_stmt_execute($stmt)) {
    // Send status update email (if user data exists)
    if ($userData) {
        require_once "../send_email.php";
        sendOrderStatusUpdate($userData['email'], $userData['name'], $order_id, $status);
    }
    header("Location: orders.php?message=status_updated");
} else {
    header("Location: orders.php?error=update_failed");
}

mysqli_stmt_close($stmt);
exit();