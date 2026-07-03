<?php
// admin/delete_product.php
require_once "admin_auth.php";

// Get and validate ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0) {
    header("Location: products.php?error=invalid_id");
    exit();
}

// Pehle product ki image ka path fetch karo
$stmt = mysqli_prepare($conn, "SELECT image FROM products WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if(!$product) {
    header("Location: products.php?error=product_not_found");
    exit();
}

// Delete from orders_items first (foreign key constraint)
$delete_items = mysqli_query($conn, "DELETE FROM order_items WHERE product_id = $id");

// Delete product from database
$stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if(mysqli_stmt_execute($stmt)) {
    // Delete image file if exists
    if(!empty($product['image'])) {
        $image_path = '../uploads/products/' . $product['image'];
        if(file_exists($image_path)) {
            unlink($image_path);
        }
    }
    mysqli_stmt_close($stmt);
    header("Location: products.php?message=deleted");
    exit();
} else {
    $error_msg = mysqli_error($conn);
    mysqli_stmt_close($stmt);
    header("Location: products.php?error=" . urlencode($error_msg));
    exit();
}
?>