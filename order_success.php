<?php
session_start();
include("header.php");

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($order_id <= 0) {
    header("Location: index.php");
    exit();
}
?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 text-center">
            
            <!-- Success Animation -->
            <div class="mb-4" data-aos="zoom-in">
                <div style="width: 120px; height: 120px; background: #10b981; border-radius: 50%; 
                            display: inline-flex; align-items: center; justify-content: center;
                            animation: successPulse 2s infinite;">
                    <span style="font-size: 4rem; color: white;">✓</span>
                </div>
            </div>

            <style>
            @keyframes successPulse {
                0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
                50% { box-shadow: 0 0 0 30px rgba(16, 185, 129, 0); }
            }
            </style>

            <!-- Message -->
            <h1 class="fw-bold text-success mb-3" data-aos="fade-up">Order Placed Successfully!</h1>
            <p class="lead mb-2" data-aos="fade-up" data-aos-delay="200">
                Thank you for your purchase! 🎉
            </p>
            <p class="text-muted mb-4" data-aos="fade-up" data-aos-delay="300">
                Your Order ID: <strong class="text-dark fs-4">#<?php echo $order_id; ?></strong>
            </p>

            <!-- Order Status Card -->
            <div class="card shadow-sm mb-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card-body text-start">
                    <h6 class="fw-bold mb-3">📋 What happens next?</h6>
                    <div class="d-flex gap-3 mb-2">
                        <span style="font-size: 1.5rem;">1️⃣</span>
                        <div>
                            <strong>Order Confirmed</strong>
                            <p class="text-muted small mb-0">We've received your order and will process it soon.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-2">
                        <span style="font-size: 1.5rem;">2️⃣</span>
                        <div>
                            <strong>Processing</strong>
                            <p class="text-muted small mb-0">Your items will be packed and prepared for shipping.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <span style="font-size: 1.5rem;">3️⃣</span>
                        <div>
                            <strong>Delivered</strong>
                            <p class="text-muted small mb-0">Your order will be delivered to your doorstep.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap justify-content-center gap-3" data-aos="fade-up" data-aos-delay="500">
                <a href="order_details.php?id=<?php echo $order_id; ?>" 
                   class="btn btn-dark px-4 py-3 fw-bold">
                    📋 View Order Details
                </a>
                <a href="products.php" class="btn btn-primary px-4 py-3 fw-bold">
                    🛍️ Continue Shopping
                </a>
                <a href="index.php" class="btn btn-outline-secondary px-4 py-3">
                    🏠 Home
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
AOS.init({ duration: 800, easing: 'ease-out', once: true });
</script>

<?php include("footer.php"); ?>