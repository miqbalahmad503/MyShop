<?php
// admin/payment_details.php
require_once "admin_auth.php";

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id <= 0) {
    die("Invalid order ID");
}

$stmt = mysqli_prepare($conn, 
    "SELECT o.*, u.name as user_name, u.email as user_email 
     FROM orders o 
     JOIN users u ON o.user_id = u.id 
     WHERE o.id = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$order) {
    die("Order not found");
}

$shipping = json_decode($order['shipping_address'], true);

$pm_labels = [
    'cod' => 'Cash on Delivery',
    'bank_transfer' => 'Bank Transfer',
    'jazzcash' => 'JazzCash',
    'easypaisa' => 'EasyPaisa'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details - Order #<?php echo $order['id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        padding-top: 5px; /* 75px ki jagah kam */
    }
</style>
</head>
<body class="bg-light">

<div class="container mt-4" style="max-width: 800px;">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">💰 Payment Details - Order #<?php echo $order['id']; ?></h5>
            <a href="orders.php" class="btn btn-sm btn-light">← Back</a>
        </div>
        <div class="card-body">
            
            <!-- Customer Info -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6>Customer</h6>
                    <p class="mb-1"><strong><?php echo htmlspecialchars($order['user_name']); ?></strong></p>
                    <p class="mb-0 text-muted"><?php echo htmlspecialchars($order['user_email']); ?></p>
                </div>
                <div class="col-md-6">
                    <h6>Order Info</h6>
                    <p class="mb-1">Total: <strong>Rs <?php echo number_format($order['total_price'], 2); ?></strong></p>
                    <p class="mb-0">Date: <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?></p>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="card mb-4 border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Payment Information</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th style="width:200px;">Method</th>
                            <td><?php echo $pm_labels[$order['payment_method']] ?? 'N/A'; ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php
                                $ps_class = 'warning';
                                if ($order['payment_status'] == 'completed') $ps_class = 'success';
                                if ($order['payment_status'] == 'failed') $ps_class = 'danger';
                                if ($order['payment_status'] == 'refunded') $ps_class = 'info';
                                ?>
                                <span class="badge bg-<?php echo $ps_class; ?> px-3 py-2">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php if (!empty($order['transaction_id'])): ?>
                        <tr>
                            <th>Transaction ID</th>
                            <td><code class="fs-6"><?php echo htmlspecialchars($order['transaction_id']); ?></code></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <!-- Shipping Info -->
            <?php if ($shipping): ?>
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0">📍 Shipping Address</h6>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong><?php echo htmlspecialchars($shipping['name']); ?></strong></p>
                    <p class="mb-1">📞 <?php echo htmlspecialchars($shipping['phone']); ?></p>
                    <p class="mb-1">🏠 <?php echo htmlspecialchars($shipping['address']); ?></p>
                    <p class="mb-0">🏙️ <?php echo htmlspecialchars($shipping['city']); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Action Buttons -->
            <?php if ($order['payment_status'] == 'pending'): ?>
            <div class="d-flex gap-2 justify-content-center">
                <form action="verify_payment.php" method="POST" class="d-inline">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <input type="hidden" name="action" value="approve">
                    <button type="submit" class="btn btn-success btn-lg px-4"
                            onclick="return confirm('Approve this payment?')">
                        ✅ Approve Payment
                    </button>
                </form>
                
                <form action="verify_payment.php" method="POST" class="d-inline">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="btn btn-danger btn-lg px-4"
                            onclick="return confirm('Reject this payment?')">
                        ❌ Reject Payment
                    </button>
                </form>
            </div>
            <?php elseif ($order['payment_status'] == 'completed'): ?>
            <div class="text-center">
                <form action="verify_payment.php" method="POST" class="d-inline">
                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                    <input type="hidden" name="action" value="refund">
                    <button type="submit" class="btn btn-warning btn-lg px-4"
                            onclick="return confirm('Process refund for this payment?')">
                        🔄 Refund Payment
                    </button>
                </form>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>