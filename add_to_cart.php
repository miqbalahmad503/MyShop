<?php
session_start();
include("config.php");

if(isset($_GET['id'])) {
    $product_id = (int)$_GET['id'];
    
    // Check if product exists and has stock
    $check = mysqli_prepare($conn, "SELECT id, name, stock FROM products WHERE id = ? LIMIT 1");
    mysqli_stmt_bind_param($check, "i", $product_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $product = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($check);
    
    if(!$product) {
        header("Location: products.php?error=not_found");
        exit();
    }
    
    // Check stock availability
    if($product['stock'] <= 0) {
        header("Location: products.php?error=out_of_stock&name=" . urlencode($product['name']));
        exit();
    }
    
    // Initialize cart if not exists
    if(!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Get current quantity in cart
    $current_in_cart = isset($_SESSION['cart'][$product_id]) ? $_SESSION['cart'][$product_id] : 0;
    $new_quantity = $current_in_cart + 1;
    
    // Check if adding more would exceed stock
    if($new_quantity > $product['stock']) {
        header("Location: products.php?error=stock_limit&name=" . urlencode($product['name']) . "&stock=" . $product['stock']);
        exit();
    }
    
    // Add to cart
    if(array_key_exists($product_id, $_SESSION['cart'])) {
        $_SESSION['cart'][$product_id] += 1;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }
    
    // Redirect with success message
    header("Location: products.php?message=added&name=" . urlencode($product['name']));
    exit();
}

// If no ID provided
header("Location: products.php");
exit();
?>