<?php
require_once "user_auth.php";

$total_orders = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $user_id"));
$pending_orders = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $user_id AND status IN ('pending', 'processing')"));
$delivered_orders = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $user_id AND status = 'delivered'"));
$recent = mysqli_query($conn, "SELECT id, total_price, status, payment_method, payment_status, created_at FROM orders WHERE user_id = $user_id ORDER BY id DESC LIMIT 5");
$spent_query = mysqli_query($conn, "SELECT SUM(total_price) as total FROM orders WHERE user_id = $user_id AND payment_status = 'completed'");
$total_spent = mysqli_fetch_assoc($spent_query)['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include "../header.php"; ?>

<div class="container mt-4">
    
    <!-- Welcome -->
    <div class="card mb-4" data-aos="fade-down">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 fw-bold"> Welcome, <?php echo htmlspecialchars($user_name); ?>!</h3>
                <p class="mb-0 opacity-75">Manage your orders and profile</p>
            </div>
            <a href="profile.php" class="btn btn-outline-light">👤 Edit Profile</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
            <div class="card text-center p-3">
                <div style="font-size: 2rem;"></div>
                <h3 class="fw-bold"><?php echo $total_orders; ?></h3>
                <small class="opacity-75">Total Orders</small>
            </div>
        </div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
            <div class="card text-center p-3">
                <div style="font-size: 2rem;"></div>
                <h3 class="fw-bold"><?php echo $pending_orders; ?></h3>
                <small class="opacity-75">Pending</small>
            </div>
        </div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
            <div class="card text-center p-3">
                <div style="font-size: 2rem;"></div>
                <h3 class="fw-bold"><?php echo $delivered_orders; ?></h3>
                <small class="opacity-75">Delivered</small>
            </div>
        </div>
        <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
            <div class="card text-center p-3">
                <div style="font-size: 2rem;"></div>
                <h4 class="fw-bold" style="background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Rs <?php echo number_format($total_spent, 0); ?>
                </h4>
                <small class="opacity-75">Total Spent</small>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="row g-3 mb-4" data-aos="fade-up">
        <div class="col-6 col-md-3"><a href="my_orders.php" class="btn btn-outline-light w-100 py-3">📋 My Orders</a></div>
        <div class="col-6 col-md-3"><a href="profile.php" class="btn btn-outline-light w-100 py-3">👤 Profile</a></div>
        <div class="col-6 col-md-3"><a href="../products.php" class="btn btn-primary w-100 py-3">🛍️ Shop</a></div>
        <div class="col-6 col-md-3"><a href="../cart.php" class="btn btn-warning w-100 py-3">🛒 Cart</a></div>
    </div>

    <!-- Recent Orders -->
    <div class="card mb-5" data-aos="fade-up">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📋 Recent Orders</h5>
            <a href="my_orders.php" class="btn btn-sm btn-outline-light">View All →</a>
        </div>
        <div class="card-body p-0">
            <?php if(mysqli_num_rows($recent) == 0): ?>
                <div class="text-center py-5">
                    <div style="font-size: 3rem;">📭</div>
                    <h5>No orders yet!</h5>
                    <a href="../products.php" class="btn btn-primary mt-2">Browse Products</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead><tr><th>ID</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr></thead>
                        <tbody>
                            <?php while($order = mysqli_fetch_assoc($recent)):
                                $sb = 'warning'; if($order['status']=='delivered') $sb='success'; if($order['status']=='cancelled') $sb='danger';
                            ?>
                            <tr>
                                <td><strong>#<?php echo $order['id']; ?></strong></td>
                                <td>Rs <?php echo number_format($order['total_price'], 2); ?></td>
                                <td><span class="badge bg-<?php echo $order['payment_status']=='completed'?'success':'warning'; ?>"><?php echo ucfirst($order['payment_status']); ?></span></td>
                                <td><span class="badge bg-<?php echo $sb; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                <td><small><?php echo date('d M Y', strtotime($order['created_at'])); ?></small></td>
                                <td><a href="../order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-light">👁️</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 600, once: true });</script>

<?php include "../footer.php"; ?>