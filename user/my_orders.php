<?php
// user/my_orders.php
require_once "user_auth.php";

// Filter
$filter = $_GET['filter'] ?? 'all';
$where = "WHERE user_id = $user_id";

switch($filter) {
    case 'pending': $where .= " AND status IN ('pending', 'processing')"; break;
    case 'shipped': $where .= " AND status = 'shipped'"; break;
    case 'delivered': $where .= " AND status = 'delivered'"; break;
    case 'cancelled': $where .= " AND status = 'cancelled'"; break;
}

$orders = mysqli_query($conn, 
    "SELECT id, total_price, status, payment_method, payment_status, created_at 
     FROM orders $where ORDER BY id DESC"
);

$all_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $user_id"));
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $user_id AND status IN ('pending','processing')"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include "../header.php"; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 My Orders</h2>
        <a href="dashboard.php" class="btn btn-outline-dark">← Dashboard</a>
    </div>

    <!-- Filters -->
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="my_orders.php" class="btn btn-sm <?php echo $filter=='all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All (<?php echo $all_count; ?>)</a>
        <a href="my_orders.php?filter=pending" class="btn btn-sm <?php echo $filter=='pending' ? 'btn-warning' : 'btn-outline-warning'; ?>">Pending (<?php echo $pending_count; ?>)</a>
        <a href="my_orders.php?filter=shipped" class="btn btn-sm <?php echo $filter=='shipped' ? 'btn-primary' : 'btn-outline-primary'; ?>">Shipped</a>
        <a href="my_orders.php?filter=delivered" class="btn btn-sm <?php echo $filter=='delivered' ? 'btn-success' : 'btn-outline-success'; ?>">Delivered</a>
        <a href="my_orders.php?filter=cancelled" class="btn btn-sm <?php echo $filter=='cancelled' ? 'btn-danger' : 'btn-outline-danger'; ?>">Cancelled</a>
    </div>

    <!-- Orders List -->
    <?php if(mysqli_num_rows($orders) == 0): ?>
        <div class="text-center py-5">
            <div style="font-size: 4rem;">📭</div>
            <h4>No orders found</h4>
            <p class="text-muted">Orders will appear here once you place them.</p>
            <a href="../products.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <?php while($order = mysqli_fetch_assoc($orders)): 
            $s_badge = 'warning';
            $s_emoji = '⏳';
            if($order['status'] == 'processing') { $s_badge = 'info'; $s_emoji = '🔄'; }
            if($order['status'] == 'shipped') { $s_badge = 'primary'; $s_emoji = '🚚'; }
            if($order['status'] == 'delivered') { $s_badge = 'success'; $s_emoji = '✅'; }
            if($order['status'] == 'cancelled') { $s_badge = 'danger'; $s_emoji = '❌'; }
            
            $pm_icons = ['cod' => '🏠', 'bank_transfer' => '🏦', 'jazzcash' => '📱', 'easypaisa' => '📱'];
        ?>
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <h5 class="mb-0">#<?php echo $order['id']; ?></h5>
                        <small class="text-muted"><?php echo date('d M Y', strtotime($order['created_at'])); ?></small>
                    </div>
                    <div class="col-md-2">
                        <strong>Rs <?php echo number_format($order['total_price'], 2); ?></strong>
                    </div>
                    <div class="col-md-2">
                        <small><?php echo ($pm_icons[$order['payment_method']] ?? '💳') . ' ' . ucfirst($order['payment_method']); ?></small>
                    </div>
                    <div class="col-md-2">
                        <span class="badge bg-<?php echo $s_badge; ?> px-3 py-2"><?php echo $s_emoji . ' ' . ucfirst($order['status']); ?></span>
                    </div>
                    <div class="col-md-2">
                        <span class="badge bg-<?php echo $order['payment_status']=='completed'?'success':'warning'; ?>">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="../order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include "../footer.php"; ?>