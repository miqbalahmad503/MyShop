<?php
// admin/add_product.php
require_once "admin_auth.php";
require_once "../config.php";

$message = '';
$messageType = '';

if(isset($_POST['add_product'])) {
    $name = trim($_POST['name'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $discount_percent = (int)($_POST['discount_percent'] ?? 0);
    $image_main = '';
    $image2 = '';
    $image3 = '';
    $image4 = '';

    $errors = [];
    
    if(empty($name)) {
        $errors[] = "Product name is required.";
    }
    
    if($price <= 0) {
        $errors[] = "Price must be greater than 0.";
    }

    // ========== UPLOAD FUNCTION ==========
    function uploadProductImage($file, $field_name) {
        global $errors;
        
        if(!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return '';
        }
        
        if($file['error'] !== UPLOAD_ERR_OK) {
            return '';
        }
        
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if(!in_array($file_ext, $allowed)) {
            $errors[] = "$field_name: Only JPG, PNG, GIF, WebP allowed.";
            return '';
        }
        
        if($file['size'] > 2097152) {
            $errors[] = "$field_name: Max 2MB allowed.";
            return '';
        }
        
        $image_name = time() . '_' . $field_name . '_' . rand(1000, 9999) . '.' . $file_ext;
        $upload_dir = '../uploads/products/';
        
        if(!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $upload_path = $upload_dir . $image_name;
        
        if(move_uploaded_file($file['tmp_name'], $upload_path)) {
            return $image_name;
        } else {
            $errors[] = "$field_name: Upload failed.";
            return '';
        }
    }

    // ========== UPLOAD IMAGES ==========
    
    // Main Image (Required)
    if(isset($_FILES['image_main']) && $_FILES['image_main']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image_main = uploadProductImage($_FILES['image_main'], 'Main Image');
    } else {
        $errors[] = "Main image is required.";
    }
    
    // Additional Images (Optional)
    if(isset($_FILES['image2']) && $_FILES['image2']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image2 = uploadProductImage($_FILES['image2'], 'Image 2');
    }
    
    if(isset($_FILES['image3']) && $_FILES['image3']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image3 = uploadProductImage($_FILES['image3'], 'Image 3');
    }
    
    if(isset($_FILES['image4']) && $_FILES['image4']['error'] !== UPLOAD_ERR_NO_FILE) {
        $image4 = uploadProductImage($_FILES['image4'], 'Image 4');
    }
    // Insert se pehle duplicate check
$check_stmt = mysqli_prepare($conn, "SELECT id FROM products WHERE name = ? LIMIT 1");
mysqli_stmt_bind_param($check_stmt, "s", $name);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$duplicate = ($check_result && mysqli_fetch_assoc($check_result)) ? true : false;
mysqli_stmt_close($check_stmt);

if ($duplicate) {
    $errors[] = "A product with the same name already exists. Please use a different name.";
}
    
    // ========== INSERT INTO DATABASE ==========
    if(empty($errors)) {
        $sql = "INSERT INTO products (name, price, description, brand, category, sku, stock, discount_percent, image, image2, image3, image4) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        
        if($stmt) {
            mysqli_stmt_bind_param($stmt, "sdssssiissss", 
                $name, 
                $price, 
                $description, 
                $brand, 
                $category, 
                $sku, 
                $stock, 
                $discount_percent, 
                $image_main, 
                $image2, 
                $image3, 
                $image4
            );
            
            if(mysqli_stmt_execute($stmt)) {
                $message = "Product added successfully!";
                $messageType = "success";
                $_POST = [];
            } else {
                $message = "Database Error: " . mysqli_error($conn);
                $messageType = "danger";
            }
            mysqli_stmt_close($stmt);
        } else {
            $message = "Database Error: " . mysqli_error($conn);
            $messageType = "danger";
        }
    } else {
        $message = implode("<br>", $errors);
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - MyShop Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css?v=3.0">
    <style>
    body {
        padding-top: 5px; /* 75px ki jagah kam */
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">MyShop Admin</a>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="products.php" class="btn btn-outline-light btn-sm active">Products</a>
            <a href="orders.php" class="btn btn-outline-light btn-sm">Orders</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5" style="max-width: 750px;">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Product</h4>
        </div>
        <div class="card-body">
            
            <?php if($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                
                <!-- Row 1 -->
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Product Name *</label>
                        <input type="text" name="name" class="form-control" required 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Price (Rs) *</label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0.01" required
                               value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                    </div>
                </div>

                <!-- Row 2 -->
                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Brand</label>
                        <input type="text" name="brand" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>"
                               placeholder="e.g., Apple, Nike">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Select</option>
                            <option value="Electronics" <?php echo (($_POST['category'] ?? '') == 'Electronics') ? 'selected' : ''; ?>>Electronics</option>
                            <option value="Fashion" <?php echo (($_POST['category'] ?? '') == 'Fashion') ? 'selected' : ''; ?>>Fashion</option>
                            <option value="Home & Garden" <?php echo (($_POST['category'] ?? '') == 'Home & Garden') ? 'selected' : ''; ?>>Home & Garden</option>
                            <option value="Sports" <?php echo (($_POST['category'] ?? '') == 'Sports') ? 'selected' : ''; ?>>Sports</option>
                            <option value="Books" <?php echo (($_POST['category'] ?? '') == 'Books') ? 'selected' : ''; ?>>Books</option>
                            <option value="Toys" <?php echo (($_POST['category'] ?? '') == 'Toys') ? 'selected' : ''; ?>>Toys</option>
                            <option value="Food" <?php echo (($_POST['category'] ?? '') == 'Food') ? 'selected' : ''; ?>>Food</option>
                            <option value="Other" <?php echo (($_POST['category'] ?? '') == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">SKU</label>
                        <input type="text" name="sku" class="form-control" 
                               value="<?php echo htmlspecialchars($_POST['sku'] ?? ''); ?>"
                               placeholder="e.g., PROD-001">
                    </div>
                </div>

                <!-- Row 3 -->
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" min="0"
                               value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Discount (%)</label>
                        <input type="number" name="discount_percent" class="form-control" min="0" max="99"
                               value="<?php echo htmlspecialchars($_POST['discount_percent'] ?? '0'); ?>">
                    </div>
                </div>

                <!-- Description -->
                <div class="mt-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>

                <!-- Images -->
                <div class="mt-3">
                    <label class="form-label fw-bold">Product Images</label>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">Main Image *</label>
                            <input type="file" name="image_main" class="form-control" accept="image/*" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Image 2 (Optional)</label>
                            <input type="file" name="image2" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Image 3 (Optional)</label>
                            <input type="file" name="image3" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Image 4 (Optional)</label>
                            <input type="file" name="image4" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <small class="text-muted">Main image required | Extra images optional | Max 2MB each</small>
                </div>

                <!-- Submit -->
                <div class="d-flex gap-2 mt-4">
                    <a href="products.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" name="add_product" class="btn btn-primary flex-grow-1 fw-bold">
                        Add Product
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>