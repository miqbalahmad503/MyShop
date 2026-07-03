<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include("header.php");
include("config.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>

<body>

<div class="container mt-4">
    <h2 class="text-center mb-4">🛒 Your Cart</h2>

<?php
if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {

    $total = 0;

    foreach($_SESSION['cart'] as $product_id => $quantity) {

        $query = "SELECT * FROM products WHERE id = " . (int)$product_id;
        $result = mysqli_query($conn, $query);

        if($result && mysqli_num_rows($result) > 0) {
            $product = mysqli_fetch_assoc($result);

            // Price calculation with discount
            $original_price = $product['price'];
            $discount_percent = $product['discount_percent'] ?? 0;
            $discounted_price = $original_price;
            
            if($discount_percent > 0) {
                $discounted_price = $original_price - ($original_price * $discount_percent / 100);
            }
            
            $subtotal = $discounted_price * $quantity;
            $total += $subtotal;
?>

    <div class="card mb-3 shadow">
        <div class="card-body">
            <h5><?php echo htmlspecialchars($product['name']); ?></h5>
            
            <!-- Price -->
            <p>
                <?php if($discount_percent > 0): ?>
                    <span class="text-decoration-line-through text-muted">Rs <?php echo number_format($original_price, 2); ?></span>
                    <span class="badge bg-danger ms-2">-<?php echo $discount_percent; ?>%</span>
                    <br>
                    <strong class="text-success">Rs <?php echo number_format($discounted_price, 2); ?></strong> each
                <?php else: ?>
                    <strong>Price: Rs <?php echo number_format($original_price, 2); ?></strong> each
                <?php endif; ?>
            </p>

            <!-- Quantity Controls -->
            <p>
                Quantity: <strong><?php echo $quantity; ?></strong>
                <br><br>

                <a href="update_cart.php?action=increase&id=<?php echo $product_id; ?>" class="btn btn-success btn-sm">+</a>
                <a href="update_cart.php?action=decrease&id=<?php echo $product_id; ?>" class="btn btn-warning btn-sm">-</a>
                <a href="update_cart.php?action=remove&id=<?php echo $product_id; ?>" class="btn btn-danger btn-sm">Remove</a>
            </p>

            <!-- Subtotal -->
            <p>
                <strong>Subtotal:</strong> 
                <strong class="text-success">Rs <?php echo number_format($subtotal, 2); ?></strong>
            </p>
        </div>
    </div>

<?php
        }
    }
?>

    <h3 class="text-end">
        <strong>Total:</strong> 
        <strong class="text-success fs-3">Rs <?php echo number_format($total, 2); ?></strong>
    </h3>

    <div class="text-end mt-3">
        <a href="checkout.php" class="btn btn-lg btn-success px-5 py-3 fw-bold">
            💳 Checkout
        </a>
    </div>

<?php
} else {
    echo "<div class='alert alert-warning text-center py-5'>
            <div style='font-size: 3rem;'>🛒</div>
            <h4>Cart is empty!</h4>
            <a href='products.php' class='btn btn-primary mt-3'>Browse Products</a>
          </div>";
}
?>

</div>

</body>
</html>

<?php include("footer.php"); ?>