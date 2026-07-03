<?php
// admin/verify_payment.php
require_once "admin_auth.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: orders.php");
    exit();
}

$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$action = $_POST['action'] ?? '';

if ($order_id <= 0 || !in_array($action, ['approve', 'reject', 'refund'])) {
    header("Location: orders.php?error=invalid_request");
    exit();
}

// Fetch order info for message
$stmt = mysqli_prepare($conn, "SELECT id, payment_method, payment_status, user_id FROM orders WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$order) {
    header("Location: orders.php?error=order_not_found");
    exit();
}

// Set payment status based on action
switch ($action) {
    case 'approve':
        $new_status = 'completed';
        $message = 'approved';
        break;
    case 'reject':
        $new_status = 'failed';
        $message = 'rejected';
        break;
    case 'refund':
        $new_status = 'refunded';
        $message = 'refunded';
        break;
    default:
        header("Location: orders.php?error=invalid_action");
        exit();
}

// Update payment status
$updateStmt = mysqli_prepare($conn, "UPDATE orders SET payment_status = ? WHERE id = ?");
mysqli_stmt_bind_param($updateStmt, "si", $new_status, $order_id);

if (mysqli_stmt_execute($updateStmt)) {
    header("Location: orders.php?message=payment_" . $message);
} else {
    header("Location: orders.php?error=update_failed");
}

mysqli_stmt_close($updateStmt);
exit();
?>