<?php
// admin/orders.php
require_once "admin_auth.php";

// ========== MESSAGES ==========
$message = '';
$messageType = '';

$msg_map = [
    'status_updated'    => ['✅ Order status updated successfully!', 'success'],
    'payment_approved'  => ['✅ Payment approved successfully!', 'success'],
    'payment_rejected'  => ['❌ Payment rejected!', 'warning'],
    'payment_refunded'  => ['🔄 Payment refunded!', 'info'],
    'update_failed'     => ['❌ Failed to update. Please try again.', 'danger'],
    'invalid_data'      => ['❌ Invalid data provided.', 'danger'],
    'invalid_request'   => ['❌ Invalid request.', 'danger'],
    'invalid_action'    => ['❌ Invalid action.', 'danger'],
    'order_not_found'   => ['❌ Order not found.', 'danger'],
];

if(isset($_GET['message']) && isset($msg_map[$_GET['message']])) {
    $message = $msg_map[$_GET['message']][0];
    $messageType = $msg_map[$_GET['message']][1];
}

if(isset($_GET['error'])) {
    $message = "❌ Error: " . htmlspecialchars($_GET['error']);
    $messageType = "danger";
}

// ========== FILTER ==========
$filter = $_GET['filter'] ?? 'all';
$where_clause = '';

switch($filter) {
    case 'pending':
        $where_clause = "WHERE o.payment_status = 'pending' AND o.payment_method != 'cod'";
        break;
    case 'processing':
        $where_clause = "WHERE o.status = 'processing'";
        break;
    case 'shipped':
        $where_clause = "WHERE o.status = 'shipped'";
        break;
    case 'delivered':
        $where_clause = "WHERE o.status = 'delivered'";
        break;
    case 'cancelled':
        $where_clause = "WHERE o.status = 'cancelled'";
        break;
    default:
        $where_clause = "";
}

// ========== FETCH ORDERS ==========
$query = "SELECT o.*, u.name as user_name, u.email as user_email
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          $where_clause
          ORDER BY o.id DESC";

$result = mysqli_query($conn, $query);

// Counts
$all_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE payment_status='pending' AND payment_method!='cod'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Orders - MyShop Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=3.0">
    <style>
        .filter-btn.active {
            background-color: #4f46e5 !important;
            color: white !important;
            border-color: #4f46e5 !important;
        }
        .payment-option:hover {
            background: #f8fafc;
        }
        
    body {
        padding-top: 5px; /* 75px ki jagah kam */
    }

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"> MyShop Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <div class="navbar-nav ms-auto d-flex gap-2 align-items-center">
                <span class="text-white me-2">👋 <?php echo htmlspecialchars($admin_name); ?></span>
                <a href="index.php" class="btn btn-outline-light btn-sm"> Dashboard</a>
                <a href="products.php" class="btn btn-outline-light btn-sm"> Products</a>
                <a href="orders.php" class="btn btn-outline-light btn-sm active"> Orders</a>
                <a href="../index.php" class="btn btn-outline-info btn-sm" target="_blank"> Site</a>
                <a href="logout.php" class="btn btn-danger btn-sm"> Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📋 All Orders</h2>
        <a href="add_product.php" class="btn btn-primary">+ Add Product</a>
    </div>

    <!-- Message -->
    <?php if($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show shadow-sm">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Filter Buttons -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="orders.php" class="btn btn-sm <?php echo ($filter=='all') ? 'btn-primary filter-btn active' : 'btn-outline-primary filter-btn'; ?>">
            All <span class="badge bg-light text-dark ms-1"><?php echo $all_count; ?></span>
        </a>
        <a href="orders.php?filter=pending" class="btn btn-sm <?php echo ($filter=='pending') ? 'btn-warning filter-btn active' : 'btn-outline-warning filter-btn'; ?>">
            ⚡ Pending Payments <span class="badge bg-dark ms-1"><?php echo $pending_count; ?></span>
        </a>
        <a href="orders.php?filter=processing" class="btn btn-sm <?php echo ($filter=='processing') ? 'btn-info filter-btn active' : 'btn-outline-info filter-btn'; ?>">
            🔄 Processing
        </a>
        <a href="orders.php?filter=shipped" class="btn btn-sm <?php echo ($filter=='shipped') ? 'btn-primary filter-btn active' : 'btn-outline-primary filter-btn'; ?>">
            🚚 Shipped
        </a>
        <a href="orders.php?filter=delivered" class="btn btn-sm <?php echo ($filter=='delivered') ? 'btn-success filter-btn active' : 'btn-outline-success filter-btn'; ?>">
            ✅ Delivered
        </a>
        <a href="orders.php?filter=cancelled" class="btn btn-sm <?php echo ($filter=='cancelled') ? 'btn-danger filter-btn active' : 'btn-outline-danger filter-btn'; ?>">
            ❌ Cancelled
        </a>
    </div>

    <!-- Orders Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div style="font-size: 3rem;">📭</div>
                                <h5>No orders found</h5>
                                <p>Orders will appear here once customers place them.</p>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php while($order = mysqli_fetch_assoc($result)): 
                            // Order Status badge
                            $status_badge = 'warning';
                            if($order['status'] == 'processing') $status_badge = 'info';
                            if($order['status'] == 'shipped') $status_badge = 'primary';
                            if($order['status'] == 'delivered') $status_badge = 'success';
                            if($order['status'] == 'cancelled') $status_badge = 'danger';
                            
                            // Payment Status badge
                            $pay_badge = 'warning';
                            if($order['payment_status'] == 'completed') $pay_badge = 'success';
                            if($order['payment_status'] == 'failed') $pay_badge = 'danger';
                            if($order['payment_status'] == 'refunded') $pay_badge = 'info';
                            
                            // Payment method icons
                            $pm_icons = [
                                'cod' => '🏠', 
                                'bank_transfer' => '🏦', 
                                'jazzcash' => '📱', 
                                'easypaisa' => '📱'
                            ];
                        ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            
                            <td>
                                <strong><?php echo htmlspecialchars($order['user_name']); ?></strong>
                                <br><small class="text-muted"><?php echo htmlspecialchars($order['user_email']); ?></small>
                            </td>
                            
                            <td><strong class="text-primary">Rs <?php echo number_format($order['total_price'], 2); ?></strong></td>
                            
                            <!-- Payment Column -->
                            <td>
                                <small><?php echo ($pm_icons[$order['payment_method']] ?? '💳') . ' ' . ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></small>
                                <br>
                                <span class="badge bg-<?php echo $pay_badge; ?> px-2 py-1">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                                
                                <?php if($order['transaction_id']): ?>
                                    <br><small class="text-muted">Txn: <?php echo htmlspecialchars($order['transaction_id']); ?></small>
                                <?php endif; ?>
                                
                                <?php if($order['payment_status'] == 'pending' && $order['payment_method'] != 'cod'): ?>
                                    <br>
                                    <a href="payment_details.php?id=<?php echo $order['id']; ?>" class="btn btn-warning btn-sm mt-1">
                                        ⚡ Verify
                                    </a>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Order Status -->
                            <td>
                                <span class="badge bg-<?php echo $status_badge; ?> px-3 py-2">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            
                            <td><small><?php echo date('d M Y', strtotime($order['created_at'])); ?></small></td>
                            
                            <!-- Actions -->
                            <td>
                                <div class="d-flex gap-1">
                                    <!-- View Order -->
                                    <a href="../order_details.php?id=<?php echo $order['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary" title="View Order">
                                        👁️
                                    </a>
                                    
                                    <!-- Payment Details -->
                                    <?php if($order['payment_method'] != 'cod'): ?>
                                    <a href="payment_details.php?id=<?php echo $order['id']; ?>" 
                                       class="btn btn-sm btn-outline-info" title="Payment Details">
                                        💰
                                    </a>
                                    <?php endif; ?>
                                    
                                    <!-- Order Status Update Button -->
                                    <button type="button" class="btn btn-sm btn-outline-warning" 
                                            title="Update Status"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#statusModal<?php echo $order['id']; ?>">
                                        ✏️
                                    </button>
                                </div>

                                <!-- Status Update Modal -->
                                <div class="modal fade" id="statusModal<?php echo $order['id']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-sm modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning text-dark">
                                                <h6 class="modal-title">Update Order #<?php echo $order['id']; ?></h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="update_order_status.php" method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                                    
                                                    <label class="form-label fw-bold">Select Status</label>
                                                    <select name="status" class="form-select">
                                                        <option value="pending" <?php echo ($order['status']=='pending')?'selected':''; ?>>⏳ Pending</option>
                                                        <option value="processing" <?php echo ($order['status']=='processing')?'selected':''; ?>>🔄 Processing</option>
                                                        <option value="shipped" <?php echo ($order['status']=='shipped')?'selected':''; ?>>🚚 Shipped</option>
                                                        <option value="delivered" <?php echo ($order['status']=='delivered')?'selected':''; ?>>✅ Delivered</option>
                                                        <option value="cancelled" <?php echo ($order['status']=='cancelled')?'selected':''; ?>>❌ Cancelled</option>
                                                    </select>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-warning btn-sm fw-bold">Update Status</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>