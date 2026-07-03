<?php
// admin/products.php
require_once "admin_auth.php";

// Handle messages
$message = '';
$messageType = '';

if(isset($_GET['message']) && $_GET['message'] == 'deleted') {
    $message = "Product deleted successfully!";
    $messageType = "success";
}
if(isset($_GET['error'])) {
    $message = "Error: " . htmlspecialchars($_GET['error']);
    $messageType = "danger";
}

// Fetch products
$result = mysqli_query($conn, "SELECT id, name, price, description, image, created_at FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - MyShop Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=3.0">
    <style>
    body {
        padding-top: 5px;
    }
</style>
</head>
<body>

<!-- Admin Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"> MyShop Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <div class="navbar-nav ms-auto d-flex gap-2 align-items-center">
                <span class="text-white me-2"> <?php echo htmlspecialchars($admin_name); ?></span>
                <a href="index.php" class="btn btn-outline-light btn-sm"> Dashboard</a>
                <a href="products.php" class="btn btn-outline-light btn-sm active"> Products</a>
                <a href="orders.php" class="btn btn-outline-light btn-sm"> Orders</a>
                <a href="../index.php" class="btn btn-outline-info btn-sm" target="_blank"> View Site</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"> Manage Products</h2>
        <a href="add_product.php" class="btn btn-primary px-4 py-2 fw-bold">
            + Add New Product
        </a>
    </div>

    <!-- Message -->
    <?php if($message): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show shadow-sm">
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Products Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width:80px;">Image</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th>Actions</th>
                            <th>Discount</th>
                            <th>Stock</th>
                            <th>Category</th>
                        </tr>

                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) == 0): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div style="font-size: 3rem;"></div>
                                <h5>No products found</h5>
                                <a href="add_product.php" class="btn btn-primary mt-2">Add First Product</a>
                            </td>
                        </tr>
                        <?php endif; ?>

                        <?php while($row = mysqli_fetch_assoc($result)): 
                            $image_path = '../uploads/products/' . $row['image'];
                            $display_image = (!empty($row['image']) && file_exists($image_path)) 
                                             ? $image_path 
                                             : 'https://via.placeholder.com/60/6c5ce7/ffffff?text=No';
                        ?>
                        <tr>
                            <td>
                                <img src="<?php echo $display_image; ?>" 
                                     alt="<?php echo htmlspecialchars($row['name']); ?>"
                                     style="width:60px; height:60px; object-fit:cover; border-radius:10px;">
                            </td>
                            <td><strong>#<?php echo $row['id']; ?></strong></td>
                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                            <td><span class="fw-bold text-primary">Rs <?php echo number_format($row['price'], 2); ?></span></td>
                            <td><small class="text-muted"><?php echo htmlspecialchars(substr($row['description'], 0, 50)); ?>...</small></td>
                            <td><small><?php echo date('d M Y', strtotime($row['created_at'])); ?></small></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this product?')">
                                        🗑️
                                    </a>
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