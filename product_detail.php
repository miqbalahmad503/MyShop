<?php
session_start();
include("config.php");
include("header.php");

// Get product ID
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($product_id <= 0) {
    echo "<div class='container mt-4'><div class='alert alert-danger'>Invalid product ID.</div></div>";
    include("footer.php");
    exit();
}

// Fetch product with all details
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$product = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

if(!$product) {
    echo "<div class='container mt-4'><div class='alert alert-warning'>Product not found.</div></div>";
    include("footer.php");
    exit();
}
// Total sold quantity
$sold_query = mysqli_prepare($conn, 
    "SELECT SUM(oi.quantity) as total_sold 
     FROM order_items oi 
     JOIN orders o ON oi.order_id = o.id 
     WHERE oi.product_id = ? AND o.status != 'cancelled'"
);
mysqli_stmt_bind_param($sold_query, "i", $product_id);
mysqli_stmt_execute($sold_query);
$sold_res = mysqli_stmt_get_result($sold_query);
$sold_data = $sold_res ? mysqli_fetch_assoc($sold_res) : null;
$total_sold = $sold_data['total_sold'] ?? 0;
mysqli_stmt_close($sold_query);

// Price calculations
$original_price = $product['price'];
$discount = $product['discount_percent'] ?? 0;
$discounted_price = $original_price;
if($discount > 0) {
    $discounted_price = $original_price - ($original_price * $discount / 100);
}
$you_save = $original_price - $discounted_price;


// Stock status
$stock = $product['stock'] ?? 0;
$in_stock = ($stock > 0);

// Collect all product images
$product_images = [];
if(!empty($product['image'])) {
    $product_images[] = 'uploads/products/' . $product['image'];
}
if(!empty($product['image2'])) {
    $product_images[] = 'uploads/products/' . $product['image2'];
}
if(!empty($product['image3'])) {
    $product_images[] = 'uploads/products/' . $product['image3'];
}
if(!empty($product['image4'])) {
    $product_images[] = 'uploads/products/' . $product['image4'];
}

if(empty($product_images)) {
    $product_images[] = 'https://via.placeholder.com/500x500/6c5ce7/ffffff?text=No+Image';
}

// Related products
$related_query = "";
$related_params = [];
$related_types = "";

if(!empty($product['category'])) {
    $related_query = "SELECT * FROM products WHERE category = ? AND id != ? ORDER BY id DESC LIMIT 4";
    $related_params = [$product['category'], $product_id];
    $related_types = "si";
} else {
    $related_query = "SELECT * FROM products WHERE id != ? ORDER BY id DESC LIMIT 4";
    $related_params = [$product_id];
    $related_types = "i";
}

$related_stmt = mysqli_prepare($conn, $related_query);
mysqli_stmt_bind_param($related_stmt, $related_types, ...$related_params);
mysqli_stmt_execute($related_stmt);
$related_result = mysqli_stmt_get_result($related_stmt);
?>

<!-- Breadcrumb -->
<div class="bg-light py-2">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <?php if(!empty($product['category'])): ?>
                    <li class="breadcrumb-item"><a href="products.php?category=<?php echo urlencode($product['category']); ?>"><?php echo htmlspecialchars($product['category']); ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
            </ol>
        </nav>
    </div>
</div>

<div class="container mt-4 mb-5">
    
    <!-- Product Main Section -->
    <div class="row g-4">
        
        <!-- Left - Images Gallery -->
        <div class="col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body p-3">
                    
                    <!-- Main Image -->
                    <div class="text-center mb-3" style="background: #f8fafc; border-radius: 12px; padding: 20px;">
                        <img id="mainImage" 
                             src="<?php echo htmlspecialchars($product_images[0]); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             style="max-height: 400px; width: auto; max-width: 100%; object-fit: contain; cursor: zoom-in;"
                             onclick="openImageZoom(this.src)">
                    </div>

                    <!-- Thumbnail Gallery -->
                    <?php if(count($product_images) > 1): ?>
                    <div class="d-flex gap-2 flex-wrap justify-content-center">
                        <?php foreach($product_images as $index => $img): ?>
                            <img src="<?php echo htmlspecialchars($img); ?>" 
                                 alt="Thumbnail <?php echo $index + 1; ?>"
                                 style="width: 70px; height: 70px; object-fit: cover; border-radius: 8px; cursor: pointer; 
                                        border: 3px solid <?php echo ($index === 0) ? '#4f46e5' : '#e2e8f0'; ?>;"
                                 onclick="changeMainImage(this.src, this)"
                                 class="thumbnail-img">
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 mt-3">
                        <?php if($in_stock): ?>
                            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" 
                               class="btn btn-primary flex-grow-1 py-3 fw-bold">
                                🛒 Add to Cart
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100 py-3 fw-bold" disabled>
                                🔒 Out of Stock
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right - Product Details -->
        <div class="col-lg-6">
            
            <!-- Brand -->
            <?php if(!empty($product['brand'])): ?>
                <small class="text-muted text-uppercase"><?php echo htmlspecialchars($product['brand']); ?></small>
            <?php endif; ?>

            <!-- Product Name -->
            <h2 class="fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h2>

            <!-- Rating Summary -->
            <?php
            $avg_query = mysqli_prepare($conn, "SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE product_id = ?");
            mysqli_stmt_bind_param($avg_query, "i", $product_id);
            mysqli_stmt_execute($avg_query);
            $avg_res = mysqli_stmt_get_result($avg_query);
            $avg_data = $avg_res ? mysqli_fetch_assoc($avg_res) : null;
            $avg_rating = round($avg_data['avg_rating'] ?? 0, 1);
            $total_reviews = $avg_data['total'] ?? 0;
            mysqli_stmt_close($avg_query);
            ?>
            <div class="mb-3">
                <?php if($total_reviews > 0): ?>
                    <span style="color: #f59e0b;">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php echo ($i <= round($avg_rating)) ? '⭐' : '☆'; ?>
                        <?php endfor; ?>
                    </span>
                    <small class="text-muted ms-2"><?php echo $avg_rating; ?> (<?php echo $total_reviews; ?> reviews)</small>
                <?php else: ?>
                    <span style="color: #ddd;">⭐⭐⭐⭐⭐</span>
                    <small class="text-muted ms-2">No reviews yet</small>
                <?php endif; ?>
                <small class="text-muted ms-2">|</small>
                <small class="text-success ms-2">📦 <?php echo $total_sold; ?>+ Sold</small>
            </div>

            <!-- Price Section -->
            <div class="card bg-light border-0 mb-3">
                <div class="card-body">
                    <?php if($discount > 0): ?>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <h3 class="fw-bold text-danger mb-0">Rs <?php echo number_format($discounted_price, 2); ?></h3>
                            <span class="text-decoration-line-through text-muted">Rs <?php echo number_format($original_price, 2); ?></span>
                            <span class="badge bg-danger px-3 py-2">-<?php echo $discount; ?>% OFF</span>
                        </div>
                        <p class="text-success mb-0 small">🎉 You save: Rs <?php echo number_format($you_save, 2); ?></p>
                    <?php else: ?>
                        <h3 class="fw-bold text-primary mb-0">Rs <?php echo number_format($original_price, 2); ?></h3>
                    <?php endif; ?>
                    <small class="text-muted">Price inclusive of all taxes</small>
                </div>
            </div>

            <!-- Stock Status -->
            <div class="mb-3">
                <?php if($in_stock): ?>
                    <?php if($stock <= 5): ?>
                        <span class="badge bg-warning text-dark px-3 py-2">⚠️ Only <?php echo $stock; ?> left in stock!</span>
                    <?php else: ?>
                        <span class="badge bg-success px-3 py-2">✅ In Stock (<?php echo $stock; ?> available)</span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="badge bg-danger px-3 py-2">❌ Out of Stock</span>
                <?php endif; ?>
            </div>

            <!-- Key Details -->
            <div class="row g-3 mb-3">
                <?php if(!empty($product['sku'])): ?>
                <div class="col-6">
                    <small class="text-muted d-block">SKU</small>
                    <strong><?php echo htmlspecialchars($product['sku']); ?></strong>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($product['category'])): ?>
                <div class="col-6">
                    <small class="text-muted d-block">Category</small>
                    <span class="badge bg-info"><?php echo htmlspecialchars($product['category']); ?></span>
                </div>
                <?php endif; ?>
                
                <?php if(!empty($product['brand'])): ?>
                <div class="col-6">
                    <small class="text-muted d-block">Brand</small>
                    <strong><?php echo htmlspecialchars($product['brand']); ?></strong>
                </div>
                <?php endif; ?>
            </div>

            <hr>

            <!-- Description -->
            <h5 class="fw-bold">📋 Product Description</h5>
            <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'] ?? 'No description available.')); ?></p>

            <!-- Features List -->
            <div class="mt-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <span style="font-size: 1.5rem;">🚚</span>
                            <small>Free Delivery</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <span style="font-size: 1.5rem;">🔄</span>
                            <small>7 Days Return</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <span style="font-size: 1.5rem;">✅</span>
                            <small>Quality Assured</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2">
                            <span style="font-size: 1.5rem;">🔒</span>
                            <small>Secure Payment</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-5">
        <h3 class="fw-bold mb-4"> Customer Reviews</h3>

        <?php
        $review_query = mysqli_prepare($conn, 
            "SELECT r.*, u.name as user_name 
             FROM reviews r 
             JOIN users u ON r.user_id = u.id 
             WHERE r.product_id = ? 
             ORDER BY r.created_at DESC"
        );
        mysqli_stmt_bind_param($review_query, "i", $product_id);
        mysqli_stmt_execute($review_query);
        $reviews = mysqli_stmt_get_result($review_query);
        $review_count = mysqli_num_rows($reviews);
        ?>

        <!-- Rating Summary Card -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        <h1 class="fw-bold text-warning mb-0 display-4"><?php echo $avg_rating; ?></h1>
                        <div class="mb-2">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= round($avg_rating)): ?>
                                    <span style="color: #f59e0b; font-size: 1.2rem;">⭐</span>
                                <?php else: ?>
                                    <span style="color: #ddd; font-size: 1.2rem;">☆</span>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <p class="text-muted mb-0"><?php echo $total_reviews; ?> review(s)</p>
                    </div>
                    <div class="col-md-9">
                        <?php
                        // Rating distribution
                        $dist_query = mysqli_prepare($conn, 
                            "SELECT rating, COUNT(*) as count FROM reviews WHERE product_id = ? GROUP BY rating ORDER BY rating DESC"
                        );
                        mysqli_stmt_bind_param($dist_query, "i", $product_id);
                        mysqli_stmt_execute($dist_query);
                        $dist_res = mysqli_stmt_get_result($dist_query);
                        $distribution = [];
                        while($d = mysqli_fetch_assoc($dist_res)) {
                            $distribution[$d['rating']] = $d['count'];
                        }
                        mysqli_stmt_close($dist_query);
                        
                        for($r = 5; $r >= 1; $r--):
                            $count = $distribution[$r] ?? 0;
                            $percent = $total_reviews > 0 ? ($count / $total_reviews) * 100 : 0;
                        ?>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <small style="width: 60px;"><?php echo $r; ?> ⭐</small>
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: <?php echo $percent; ?>%;"></div>
                            </div>
                            <small style="width: 30px;"><?php echo $count; ?></small>
                        </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Review Messages -->
        <?php if(isset($_GET['message']) && $_GET['message'] == 'review_added'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                ✅ Review submitted successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(isset($_GET['error']) && $_GET['error'] == 'already_reviewed'): ?>
            <div class="alert alert-warning alert-dismissible fade show">
                ⚠️ You have already reviewed this product.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Review Form -->
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php
            $check_review = mysqli_prepare($conn, "SELECT id FROM reviews WHERE product_id = ? AND user_id = ? LIMIT 1");
            mysqli_stmt_bind_param($check_review, "ii", $product_id, $_SESSION['user_id']);
            mysqli_stmt_execute($check_review);
            $check_res = mysqli_stmt_get_result($check_review);
            $has_reviewed = ($check_res && mysqli_fetch_assoc($check_res)) ? true : false;
            mysqli_stmt_close($check_review);
            ?>
            
            <?php if(!$has_reviewed): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-warning text-dark fw-bold">
                    ✍️ Write a Review
                </div>
                <div class="card-body">
                    <form action="add_review.php" method="POST" onsubmit="return validateRating()">
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Your Rating *</label>
                            
                        </div>

                        <div class="mb-3">
    <label class="form-label fw-semibold">Your Rating *</label>
    <div class="star-rating-container" style="font-size: 2rem; cursor: pointer;">
        <span class="star" data-value="1" style="color: #ddd;">⭐</span>
        <span class="star" data-value="2" style="color: #ddd;">⭐</span>
        <span class="star" data-value="3" style="color: #ddd;">⭐</span>
        <span class="star" data-value="4" style="color: #ddd;">⭐</span>
        <span class="star" data-value="5" style="color: #ddd;">⭐</span>
    </div>
    <input type="hidden" name="rating" id="ratingValue" value="0" required>
    <small class="text-muted" id="ratingText">Click on a star to rate</small>
</div>

                        <button type="submit" class="btn btn-warning fw-bold px-4">
                            Submit Review
                        </button>
                    </form>
                </div>
            </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <a href="login.php" class="alert-link">Login</a> to write a review.
            </div>
        <?php endif; ?>

        <!-- Reviews List -->
        <?php if($review_count == 0): ?>
            <div class="text-center py-5 text-muted">
                <div style="font-size: 3rem;">💬</div>
                <h5>No reviews yet</h5>
                <p>Be the first to review this product!</p>
            </div>
        <?php else: ?>
            <?php while($review = mysqli_fetch_assoc($reviews)): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <div style="width: 40px; height: 40px; background: #4f46e5; color: white; border-radius: 50%; 
                                            display: flex; align-items: center; justify-content: center; font-weight: bold;">
                                    <?php echo strtoupper(substr($review['user_name'], 0, 1)); ?>
                                </div>
                                <strong><?php echo htmlspecialchars($review['user_name']); ?></strong>
                            </div>
                            <div class="mb-1">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php echo ($i <= $review['rating']) ? '<span style="color: #f59e0b;">⭐</span>' : '<span style="color: #ddd;">☆</span>'; ?>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <small class="text-muted"><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                    </div>
                    <?php if(!empty($review['review_text'])): ?>
                        <p class="mt-2 mb-0"><?php echo htmlspecialchars($review['review_text']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php endif; ?>
        <?php mysqli_stmt_close($review_query); ?>
    </div>

    <!-- Related Products -->
    <?php if(mysqli_num_rows($related_result) > 0): ?>
    <div class="mt-5">
        <h3 class="fw-bold mb-4"> Related Products</h3>
        <div class="row">
            <?php while($related = mysqli_fetch_assoc($related_result)): 
                $rel_image = (!empty($related['image']) && file_exists('uploads/products/' . $related['image'])) 
                             ? 'uploads/products/' . $related['image'] 
                             : 'https://via.placeholder.com/300x200/6c5ce7/ffffff?text=Product';
                $rel_discount = $related['discount_percent'] ?? 0;
                $rel_price = $related['price'];
                $rel_discounted = $rel_discount > 0 ? $rel_price - ($rel_price * $rel_discount / 100) : $rel_price;
            ?>
            <div class="col-md-3 col-6 mb-3">
                <div class="card h-100 shadow-sm">
                    <a href="product_detail.php?id=<?php echo $related['id']; ?>">
                        <img src="<?php echo $rel_image; ?>" class="card-img-top" 
                             alt="<?php echo htmlspecialchars($related['name']); ?>"
                             style="height: 180px; object-fit: cover;">
                    </a>
                    <div class="card-body p-2">
                        <small class="fw-bold"><?php echo htmlspecialchars(substr($related['name'], 0, 30)); ?>...</small>
                        <div class="mt-1">
                            <?php if($rel_discount > 0): ?>
                                <small class="text-decoration-line-through text-muted">Rs <?php echo number_format($rel_price, 0); ?></small>
                                <strong class="text-danger ms-1">Rs <?php echo number_format($rel_discounted, 0); ?></strong>
                            <?php else: ?>
                                <strong class="text-primary">Rs <?php echo number_format($rel_price, 0); ?></strong>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php 
    mysqli_stmt_close($related_stmt);
    endif; 
    ?>

</div>

<!-- Image Zoom Modal -->
<div id="imageZoomModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
     background: rgba(0,0,0,0.9); z-index: 9999; cursor: zoom-out;"
     onclick="closeImageZoom()">
    <span style="position: absolute; top: 20px; right: 30px; color: white; font-size: 2rem; cursor: pointer;">✕</span>
    <img id="zoomedImage" src="" style="max-width: 90%; max-height: 90%; 
         position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
</div>

<style>
/* Star Rating System */
.star-rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: flex-end;
    gap: 5px;
}

.star-rating input[type="radio"] {
    display: none;
}

.star-rating label {
    font-size: 2rem;
    cursor: pointer;
    color: #ddd;
    transition: color 0.2s ease;
    user-select: none;
}

.star-rating label:hover,
.star-rating label:hover ~ label,
.star-rating input[type="radio"]:checked ~ label {
    color: #f59e0b;
}

/* When a star is selected, keep it and all to the right highlighted */
.star-rating input[type="radio"]:checked + label,
.star-rating input[type="radio"]:checked + label ~ label {
    color: #f59e0b;
}
.star {
    display: inline-block;
    transition: all 0.2s ease;
    user-select: none;
}

.star:hover {
    transform: scale(1.2) !important;
}

.star-rating-container {
    display: inline-flex;
    gap: 5px;
}
</style>

<script>
// Change main image
function changeMainImage(src, element) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumbnail-img').forEach(img => {
        img.style.borderColor = '#e2e8f0';
    });
    element.style.borderColor = '#4f46e5';
}

// Image zoom
function openImageZoom(src) {
    document.getElementById('imageZoomModal').style.display = 'block';
    document.getElementById('zoomedImage').src = src;
}
function closeImageZoom() {
    document.getElementById('imageZoomModal').style.display = 'none';
}
document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') closeImageZoom();
});
</script>
<script>
// ========== STAR RATING SYSTEM ==========
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('ratingValue');
    const ratingText = document.getElementById('ratingText');
    let currentRating = 0;

    const ratingMessages = {
        0: 'Click on a star to rate',
        1: 'Poor 😞',
        2: 'Fair 😐',
        3: 'Good 🙂',
        4: 'Very Good 😊',
        5: 'Excellent 🤩'
    };

    stars.forEach(star => {
        // Hover effect
        star.addEventListener('mouseover', function() {
            const value = parseInt(this.getAttribute('data-value'));
            highlightStars(value);
        });

        // Mouse leave - reset to current rating
        star.addEventListener('mouseleave', function() {
            highlightStars(currentRating);
        });

        // Click - set rating
        star.addEventListener('click', function() {
            currentRating = parseInt(this.getAttribute('data-value'));
            ratingInput.value = currentRating;
            ratingText.textContent = ratingMessages[currentRating];
            highlightStars(currentRating);
        });
    });

    function highlightStars(count) {
        stars.forEach(star => {
            const value = parseInt(star.getAttribute('data-value'));
            if (value <= count) {
                star.style.color = '#f59e0b';
                star.style.transform = 'scale(1.1)';
            } else {
                star.style.color = '#ddd';
                star.style.transform = 'scale(1)';
            }
        });
    }
});
</script>

<?php include("footer.php"); ?>