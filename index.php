<?php
session_start();
include("header.php");
include("config.php");
?>

<!-- Hero Section -->
<section style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 40%, #a855f7 100%); color: white; padding: 100px 0 80px; position: relative; overflow: hidden;">
    <!-- Decorative circles -->
    <div style="position: absolute; width: 400px; height: 400px; background: rgba(255,255,255,0.1); border-radius: 50%; top: -100px; right: -100px;"></div>
    <div style="position: absolute; width: 300px; height: 300px; background: rgba(255,255,255,0.05); border-radius: 50%; bottom: -50px; left: -50px;"></div>
    
    <div class="container text-center" style="position: relative; z-index: 1;">
        <h1 class="fw-bold display-4 mb-3">🛍️ Welcome to MyShop</h1>
        <p class="lead mb-4" style="font-size: 1.3rem; opacity: 0.95;">Discover amazing products at unbeatable prices</p>
        <a href="products.php" class="btn btn-light btn-lg px-5 py-3 fw-bold" style="border-radius: 50px; color: #4f46e5;">
             Shop Now
        </a>
    </div>
</section>

<!-- Features Section -->
<section style="background: #ffffff; padding: 60px 0;">
    <div class="container">
        <div class="row g-4">
            <!-- Free Shipping -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <span class="feature-icon">
                        <i class="bi bi-truck"></i>
                    </span>
                    <h5>Free Shipping</h5>
                    <p class="text-muted">On orders above Rs 1000</p>
                </div>
            </div>

            <!-- Secure Payment -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <span class="feature-icon">
                        <i class="bi bi-shield-lock-fill"></i>
                    </span>
                    <h5>Secure Payment</h5>
                    <p class="text-muted">100% secure transactions</p>
                </div>
            </div>

            <!-- 24/7 Support -->
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-card">
                    <span class="feature-icon">
                        <i class="bi bi-headset"></i>
                    </span>
                    <h5>24/7 Support</h5>
                    <p class="text-muted">Always here to help you</p>
                </div>
            </div>
        </div>
    </div>

</section>
<!-- Featured Products -->
<section style="background: #f8fafc; padding: 80px 0;">
    <div class="container">
        <div class="section-title" data-aos="fade-down">
            <h2> Featured Products</h2>
            <p class="text-muted">Handpicked just for you</p>
        </div>

        <div class="row">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 6");

            if(mysqli_num_rows($result) == 0):
            ?>
                <div class="col-12 text-center py-5" data-aos="fade-up">
                    <div style="font-size: 5rem;"></div>
                    <h4 class="fw-bold mt-3">No products yet!</h4>
                    <p class="text-muted">Check back soon for new arrivals.</p>
                </div>
            <?php
            endif;

            $delay = 100;
            while($row = mysqli_fetch_assoc($result)):
                
                // Image handling
                $image_path = 'uploads/products/' . $row['image'];
                $display_image = (!empty($row['image']) && file_exists($image_path))
                                 ? $image_path
                                 : 'https://via.placeholder.com/350x250/6c5ce7/ffffff?text=Product';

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

                        <!-- SKU -->
                        <?php if(!empty($row['sku'])): ?>
                            <small class="text-muted d-block mb-2">SKU: <?php echo htmlspecialchars($row['sku']); ?></small>
                        <?php endif; ?>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-outline-primary btn-sm flex-grow-1">
                                 View Details
                            </a>
                            <?php if($in_stock): ?>
                                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-primary btn-sm">
                                    🛒
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>🔒</button>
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

        <!-- View All Button -->
        <div class="text-center mt-4" data-aos="zoom-in">
            <a href="products.php" class="btn btn-outline-primary btn-lg px-5 py-3 fw-bold" style="border-radius: 50px;">
                View All Products →
            </a>
        </div>
    </div>
</section>

<!-- Scroll to Top Button -->
<button class="scroll-top" id="scrollTopBtn" onclick="scrollToTop()" 
        style="position: fixed; bottom: 25px; right: 25px; width: 50px; height: 50px; 
               background: #4f46e5; color: white; border: none; border-radius: 50%; 
               font-size: 1.3rem; cursor: pointer; display: none; z-index: 999; 
               box-shadow: 0 10px 30px rgba(79,70,229,0.3);">↑</button>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
// Initialize AOS
AOS.init({ duration: 600, easing: 'ease-in-out', once: true });

// Scroll to top button
window.onscroll = function() {
    const btn = document.getElementById('scrollTopBtn');
    if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
        btn.style.display = "block";
    } else {
        btn.style.display = "none";
    }
};

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
</script>

<?php include("footer.php"); ?>