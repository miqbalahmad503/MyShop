<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

// Must be logged in (normal user)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($order_id <= 0) {
    include "header.php";
    echo "<div class='container mt-4'><div class='alert alert-danger'>Invalid order ID.</div></div>";
    include "footer.php";
    exit();
}

// Fetch order (with all columns)
$stmt = mysqli_prepare($conn, 
    "SELECT id, user_id, total_price, status, payment_method, payment_status, transaction_id, shipping_address, customer_phone, created_at 
     FROM orders WHERE id = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$order = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

include "header.php";

if (!$order) {
    echo "<div class='container mt-4'><div class='alert alert-warning'>Order not found.</div></div>";
    include "footer.php";
    exit();
}

// Ownership check
if ((int)$order['user_id'] !== $user_id) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Access denied. This order does not belong to you.</div></div>";
    include "footer.php";
    exit();
}

// Fetch items with JOIN
$itemStmt = mysqli_prepare(
    $conn,
    "SELECT p.name, p.image, oi.quantity, oi.price
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = ?"
);
mysqli_stmt_bind_param($itemStmt, "i", $order_id);
mysqli_stmt_execute($itemStmt);
$itemRes = mysqli_stmt_get_result($itemStmt);

// Status badge color
$status_badge_class = 'bg-warning text-dark';
switch($order['status']) {
    case 'processing': $status_badge_class = 'bg-info text-white'; break;
    case 'shipped':    $status_badge_class = 'bg-primary'; break;
    case 'delivered':  $status_badge_class = 'bg-success'; break;
    case 'cancelled':  $status_badge_class = 'bg-danger'; break;
}

// Payment status badge
$pay_status_class = 'bg-warning text-dark';
switch($order['payment_status']) {
    case 'completed': $pay_status_class = 'bg-success'; break;
    case 'failed':    $pay_status_class = 'bg-danger'; break;
    case 'refunded':  $pay_status_class = 'bg-info'; break;
}

// Payment method labels
$pm_labels = [
    'cod' => '🏠 Cash on Delivery',
    'bank_transfer' => '🏦 Bank Transfer',
    'jazzcash' => '📱 JazzCash',
    'easypaisa' => '📱 EasyPaisa'
];

// Parse shipping address
$shipping = json_decode($order['shipping_address'], true);
?>

<div class="container mt-4">
    <h2 class="mb-3">Order #<?php echo (int)$order['id']; ?></h2>

    <!-- Order Info Card -->
    <div class="card mb-3 shadow">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <strong>📅 Date:</strong><br>
                    <?php echo date('d M Y, h:i A', strtotime($order['created_at'])); ?>
                </div>
                <div class="col-md-4">
                    <strong>💰 Total:</strong><br>
                    <span class="fs-5 fw-bold text-primary">Rs <?php echo number_format($order['total_price'], 2); ?></span>
                </div>
                <div class="col-md-4">
                    <strong>📦 Order Status:</strong><br>
                    <span class="badge <?php echo $status_badge_class; ?> px-3 py-2 fs-6">
                        <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                    </span>
                </div>
            </div>

            <hr>

            <!-- Payment & Shipping Info -->
            <div class="row mt-2">
                <div class="col-md-4">
                    <strong>💳 Payment Method:</strong><br>
                    <?php echo $pm_labels[$order['payment_method']] ?? 'N/A'; ?>
                </div>
                <div class="col-md-4">
                    <strong>💵 Payment Status:</strong><br>
                    <span class="badge <?php echo $pay_status_class; ?> px-3 py-2">
                        <?php echo ucfirst(htmlspecialchars($order['payment_status'])); ?>
                    </span>
                </div>
                <div class="col-md-4">
                    <?php if(!empty($order['transaction_id'])): ?>
                        <strong>🧾 Transaction ID:</strong><br>
                        <code><?php echo htmlspecialchars($order['transaction_id']); ?></code>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Shipping Address -->
            <?php if($shipping): ?>
            <div class="mt-3 p-3 bg-light rounded border">
                <strong>📍 Shipping Address:</strong><br>
                <div class="ms-3 mt-1">
                    <strong><?php echo htmlspecialchars($shipping['name']); ?></strong><br>
                    📞 <?php echo htmlspecialchars($shipping['phone']); ?><br>
                    🏠 <?php echo htmlspecialchars($shipping['address']); ?><br>
                    🏙️ <?php echo htmlspecialchars($shipping['city']); ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Products Table -->
    <h4 class="mb-2">🛍️ Products</h4>

    <div class="card shadow mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th style="width:60px;">Image</th>
                            <th>Product</th>
                            <th style="width:100px;">Price</th>
                            <th style="width:80px;">Qty</th>
                            <th style="width:120px;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sum = 0.0;
                    while ($item = mysqli_fetch_assoc($itemRes)) {
                        $qty = (int)$item['quantity'];
                        $price = (float)$item['price'];
                        $sub = $qty * $price;
                        $sum += $sub;
                        
                        // Product image
                        $img = !empty($item['image']) ? 'uploads/products/' . $item['image'] : 'https://via.placeholder.com/50';
                    ?>
                        <tr>
                            <td>
                                <img src="<?php echo htmlspecialchars($img); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                            </td>
                            <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                            <td>Rs <?php echo number_format($price, 2); ?></td>
                            <td><?php echo $qty; ?></td>
                            <td><strong>Rs <?php echo number_format($sub, 2); ?></strong></td>
                        </tr>
                    <?php
                    }
                    mysqli_stmt_close($itemStmt);
                    ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <th colspan="4" class="text-end fs-5">Total:</th>
                            <th class="fs-5 text-primary">Rs <?php echo number_format($sum, 2); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="d-flex gap-2 mb-5">
        <a href="products.php" class="btn btn-primary px-4">
            ← Continue Shopping
        </a>
        <a href="cart.php" class="btn btn-outline-dark">
            🛒 View Cart
        </a>
    </div>
</div>

<?php include "footer.php"; ?>