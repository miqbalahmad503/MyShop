<?php
session_start();
include("header.php");
?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h2 class="h4 mb-0">📜 Terms & Conditions</h2>
        </div>
        <div class="card-body">
            <p class="text-muted">Effective Date: <?php echo date('F d, Y'); ?></p>

            <h5>1. Acceptance of Terms</h5>
            <p>By accessing and using MyShop, you agree to comply with these Terms & Conditions. If you do not agree, please do not use our services.</p>

            <h5>2. Account Responsibility</h5>
            <p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account. Notify us immediately of any unauthorized use.</p>

            <h5>3. Product Information</h5>
            <p>We strive to display accurate product images, descriptions, and prices. However, we do not guarantee that all information is error-free. In case of a pricing error, we reserve the right to cancel orders.</p>

            <h5>4. Orders & Payment</h5>
            <p>All orders are subject to acceptance and availability. We accept COD, Bank Transfer, JazzCash, and EasyPaisa. Payment must be received in full before order processing (for prepaid methods).</p>

            <h5>5. Shipping</h5>
            <p>Delivery times are estimates and may vary. MyShop is not liable for delays caused by courier services or unforeseen circumstances. Shipping charges are non-refundable.</p>

            <h5>6. Intellectual Property</h5>
            <p>All content on this website (logos, text, graphics, code) is the property of MyShop and protected by copyright laws. Unauthorized use is prohibited.</p>

            <h5>7. Limitation of Liability</h5>
            <p>MyShop shall not be liable for any indirect, incidental, or consequential damages arising from the use of our products or services.</p>

            <h5>8. Changes to Terms</h5>
            <p>We reserve the right to update these terms at any time. Continued use of the site after changes constitutes acceptance.</p>

            <p class="mt-3">If you have any questions, contact us at <a href="mailto:support@myshop.com">support@myshop.com</a>.</p>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>