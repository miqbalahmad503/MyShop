<?php
session_start();
include("header.php");
?>

<div class="container mt-4 mb-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h2 class="h4 mb-0">🔄 Refund & Return Policy</h2>
        </div>
        <div class="card-body">
            <p class="text-muted">Last updated: <?php echo date('F Y'); ?></p>

            <h5>1. Return Eligibility</h5>
            <p>You may return most new, unopened items within <strong>7 days</strong> of delivery for a full refund. Items must be in their original packaging with all accessories.</p>

            <h5>2. Non-Returnable Items</h5>
            <ul>
                <li>Gift cards</li>
                <li>Downloadable software products</li>
                <li>Personal care items (opened)</li>
                <li>Perishable goods</li>
            </ul>

            <h5>3. Refund Process</h5>
            <p>Once we receive your returned item, we will inspect it and notify you. If approved, your refund will be processed within <strong>5-7 business days</strong> to your original payment method.</p>

            <h5>4. Shipping Costs</h5>
            <p>Return shipping costs are the responsibility of the customer unless the return is due to our error (damaged/defective item). Original shipping charges are non-refundable.</p>

            <h5>5. How to Initiate a Return</h5>
            <p>Contact our support team at <a href="mailto:support@myshop.com">support@myshop.com</a> or call +92 300 1234567 with your order ID. We will provide return instructions.</p>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>