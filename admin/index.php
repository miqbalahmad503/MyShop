<?php
require_once "admin_auth.php";

$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$product_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$order_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
$revenue_query = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders WHERE payment_status = 'completed'");
$revenue = mysqli_fetch_assoc($revenue_query)['total'] ?? 0;
$pending_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE payment_status = 'pending' AND payment_method != 'cod'"));
$recent_orders = mysqli_query($conn, "SELECT o.id, o.total_price, o.status, o.payment_method, o.payment_status, o.created_at, u.name as user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <style>
    body {
        padding-top: 5px; /* 75px ki jagah kam */
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Admin</a>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm"> Dashboard</a>
            <a href="products.php" class="btn btn-outline-light btn-sm"> Products</a>
            <a href="orders.php" class="btn btn-outline-light btn-sm"> Orders</a>
            <a href="../index.php" class="btn btn-outline-info btn-sm"> Site</a>
            <a href="logout.php" class="btn btn-danger btn-sm"> Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2 class="mb-4 fw-bold"> Dashboard</h2>

    <?php if($pending_count > 0): ?>
        <div class="alert alert-warning"><strong>⚠️ <?php echo $pending_count; ?></strong> pending payment(s)! <a href="orders.php?filter=pending" class="btn btn-sm btn-dark ms-3">Review</a></div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6" data-aos="fade-up"><div class="card text-center p-3"><div style="font-size:2rem;"></div><h3><?php echo $user_count; ?></h3><small>Users</small></div></div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100"><div class="card text-center p-3"><div style="font-size:2rem;"></div><h3><?php echo $product_count; ?></h3><small>Products</small></div></div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200"><div class="card text-center p-3"><div style="font-size:2rem;"></div><h3><?php echo $order_count; ?></h3><small>Orders</small></div></div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300"><div class="card text-center p-3"><div style="font-size:2rem;"></div><h4>Rs <?php echo number_format($revenue, 0); ?></h4><small>Revenue</small></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><a href="products.php" class="btn btn-outline-light w-100 py-4"> Manage Products</a></div>
        <div class="col-md-4"><a href="orders.php" class="btn btn-outline-light w-100 py-4"> View Orders</a></div>
        <div class="col-md-4"><a href="add_product.php" class="btn btn-primary w-100 py-4">➕ Add Product</a></div>
    </div>

    <div class="card mb-5">
        <div class="card-header d-flex justify-content-between"><h5 class="mb-0"> Recent Orders</h5><a href="orders.php" class="btn btn-sm btn-outline-light">View All →</a></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php if(mysqli_num_rows($recent_orders)==0): ?>
                            <tr><td colspan="6" class="text-center py-4"> No orders</td></tr>
                        <?php endif; ?>
                        <?php while($order = mysqli_fetch_assoc($recent_orders)):
                            $sb = 'warning'; if($order['status']=='delivered') $sb='success'; if($order['status']=='cancelled') $sb='danger';
                            $pb = $order['payment_status']=='completed'?'success':'warning';
                        ?>
                        <tr>
                            <td><strong>#<?php echo $order['id']; ?></strong></td>
                            <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                            <td>Rs <?php echo number_format($order['total_price'],2); ?></td>
                            <td><span class="badge bg-<?php echo $pb; ?>"><?php echo ucfirst($order['payment_status']); ?></span></td>
                            <td><span class="badge bg-<?php echo $sb; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><small><?php echo date('d M Y', strtotime($order['created_at'])); ?></small></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 600, once: true });</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>