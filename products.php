<?php
session_start();
include("config.php");

// ========== MESSAGES ==========
$msg = '';
$msgType = '';

// Success: Added to cart
if(isset($_GET['message']) && $_GET['message'] == 'added') {
    $product_name = $_GET['name'] ?? 'Product';
    $msg = "✅ <strong>" . htmlspecialchars($product_name) . "</strong> added to cart! <a href='cart.php' class='alert-link'>View Cart →</a>";
    $msgType = 'success';
}

// Error: Out of stock
if(isset($_GET['error']) && $_GET['error'] == 'out_of_stock') {
    $product_name = $_GET['name'] ?? 'This product';
    $msg = "❌ <strong>" . htmlspecialchars($product_name) . "</strong> is out of stock!";
    $msgType = 'danger';
}

// Error: Stock limit reached
if(isset($_GET['error']) && $_GET['error'] == 'stock_limit') {
    $product_name = $_GET['name'] ?? 'Product';
    $stock = $_GET['stock'] ?? 0;
    $msg = "⚠️ Only <strong>{$stock}</strong> units of <strong>" . htmlspecialchars($product_name) . "</strong> available!";
    $msgType = 'warning';
}

// Error: Product not found
if(isset($_GET['error']) && $_GET['error'] == 'not_found') {
    $msg = "❌ Product not found!";
    $msgType = 'danger';
}

include("header.php");

// Search & Filter
$search = $_GET['search'] ?? '';
$category_filter = $_GET['category'] ?? '';
$where_clause = "WHERE 1=1";

if(!empty($search)) {
    $search = mysqli_real_escape_string($conn, $search);
    $where_clause .= " AND (name LIKE '%$search%' OR description LIKE '%$search%' OR brand LIKE '%$search%')";
}

if(!empty($category_filter)) {
    $category_filter = mysqli_real_escape_string($conn, $category_filter);
    $where_clause .= " AND category = '$category_filter'";
}

$result = mysqli_query($conn, "SELECT * FROM products $where_clause ORDER BY id DESC");

// Get unique categories for filter
$cat_result = mysqli_query($conn, "SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != ''");
$categories = [];
while($cat_row = mysqli_fetch_assoc($cat_result)) {
    $categories[] = $cat_row['category'];
}
?>

<!-- Products Header -->
<section style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; padding: 50px 0 40px;">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">🛍️ Our Products</h1>
        <p class="opacity-90">Find your perfect item at the best prices</p>
    </div>
</section>

<!-- Products Grid -->
<div class="container mt-4 mb-5">

    <!-- Message Display -->
    <?php if($msg): ?>
        <div class="alert alert-<?php echo $msgType; ?> alert-dismissible fade show shadow-sm" data-aos="fade-down">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search & Filter Bar -->
    <div class="card shadow-sm mb-4" data-aos="fade-down">
        <div class="card-body">
            <form method="GET" class="row g-2 align-items-end">
                <!-- Search -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">🔍 Search Products</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by name, description, brand..."
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <!-- Category Filter -->
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">📂 Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo ($category_filter == $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Buttons -->
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary w-100">🔍 Filter</button>
                    <?php if(!empty($search) || !empty($category_filter)): ?>
                        <a href="products.php" class="btn btn-outline-secondary">✕</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if(mysqli_num_rows($result) == 0): ?>
        <!-- Empty State -->
        <div class="text-center py-5" data-aos="fade-up">
            <div style="font-size: 5rem;">📦</div>
            <h4 class="fw-bold mt-3">No products found!</h4>
            <p class="text-muted">
                <?php echo (!empty($search)) ? "No results for \"" . htmlspecialchars($search) . "\"" : "Check back soon for new arrivals."; ?>
            </p>
            <?php if(!empty($search) || !empty($category_filter)): ?>
                <a href="products.php" class="btn btn-primary mt-2">View All Products</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        
        <!-- Results Count -->
        <p class="text-muted mb-3" data-aos="fade-up">
            Showing <strong><?php echo mysqli_num_rows($result); ?></strong> product(s)
            <?php if(!empty($search)): ?> for "<strong><?php echo htmlspecialchars($search); ?></strong>"<?php endif; ?>
            <?php if(!empty($category_filter)): ?> in <strong><?php echo htmlspecialchars($category_filter); ?></strong><?php endif; ?>
        </p>

        <!-- Products Grid -->
        <div class="row">
            <?php 
            $delay = 50;
            while($row = mysqli_fetch_assoc($result)): 
                
                // Image handling
                $image_path = 'uploads/products/' . $row['image'];
                $display_image = (!empty($row['image']) && file_exists($image_path)) 
                                 ? $image_path 
                                 : 'https://via.placeholder.com/350x250/6c5ce7/ffffff?text=No+Image';
                
                // Price calculations
                $original_price = $row['price'];
                $discount = $row['discount_percent'] ?? 0;
                $discounted_price = $original_price;
                if($discount > 0) {
                    $discounted_price = $original_price - ($original_price * $discount / 100);
                }
                
                // Stock status
                $stock = $row['stock'] ?? 0;
                $in_stock = ($stock > 0);
            ?>
            <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="product-card card h-100">
                    
                    <!-- Badges -->
                    <div class="position-absolute" style="top: 10px; left: 10px; z-index: 10;">
                        <?php if($discount > 0): ?>
                            <span class="badge bg-danger px-2 py-1">-<?php echo $discount; ?>% OFF</span>
                        <?php endif; ?>
                        <?php if(!$in_stock): ?>
                            <span class="badge bg-dark px-2 py-1 ms-1">Out of Stock</span>
                        <?php elseif($stock <= 5): ?>
                            <span class="badge bg-warning text-dark px-2 py-1 ms-1">Only <?php echo $stock; ?> left</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Product Image -->
                    <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                        <img src="<?php echo $display_image; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($row['name']); ?>"
                             loading="lazy">
                    </a>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        
                        <!-- Brand & Category -->
                        <div class="mb-2">
                            <?php if(!empty($row['brand'])): ?>
                                <small class="text-muted"><?php echo htmlspecialchars($row['brand']); ?></small>
                            <?php endif; ?>
                            <?php if(!empty($row['category'])): ?>
                                <span class="badge bg-light text-dark ms-1"><?php echo htmlspecialchars($row['category']); ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Product Name -->
                        <h6 class="card-title">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="text-dark text-decoration-none">
                                <?php echo htmlspecialchars($row['name']); ?>
                            </a>
                        </h6>
                        
                        <!-- Description -->
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo htmlspecialchars(substr($row['description'] ?? '', 0, 80)); ?>...
                        </p>
                        
                        <!-- Price -->
                        <div class="mt-auto">
                            <?php if($discount > 0): ?>
                                <p class="mb-0">
                                    <span class="text-decoration-line-through text-muted small">
                                        Rs <?php echo number_format($original_price, 2); ?>
                                    </span>
                                </p>
                                <h5 class="fw-bold text-danger mb-2">
                                    Rs <?php echo number_format($discounted_price, 2); ?>
                                </h5>
                            <?php else: ?>
                                <h5 class="fw-bold text-primary mb-2">
                                    Rs <?php echo number_format($original_price, 2); ?>
                                </h5>
                            <?php endif; ?>
                        </div>

                        <!-- Stock Info -->
                        <div class="mb-2">
                            <?php if($in_stock): ?>
                                <?php if($stock <= 5): ?>
                                    <small class="text-warning fw-semibold">⚠️ Hurry! Only <?php echo $stock; ?> left</small>
                                <?php else: ?>
                                    <small class="text-success">✅ In Stock</small>
                                <?php endif; ?>
                            <?php else: ?>
                                <small class="text-danger fw-semibold">❌ Out of Stock</small>
                            <?php endif; ?>
                        </div>

                        <!-- SKU -->
                        <?php if(!empty($row['sku'])): ?>
                            <small class="text-muted d-block mb-2">SKU: <?php echo htmlspecialchars($row['sku']); ?></small>
                        <?php endif; ?>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-primary btn-sm flex-grow-1">
                                👁️ View Details
                            </a>
                            <?php if($in_stock): ?>
                                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-primary btn-sm" title="Add to Cart">
                                    🛒
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled title="Out of Stock">🔒</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                $delay += 75;
            endwhile; 
            ?>
        </div>
    <?php endif; ?>
</div>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 600, easing: 'ease-in-out', once: true });
</script>

<?php include("footer.php"); ?>