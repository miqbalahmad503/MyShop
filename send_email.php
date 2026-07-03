<?php
// send_email.php
// Email sending helper function

/**
 * Send email - Development Mode (Logs to file instead of sending)
 * 
 * For PRODUCTION: Comment out dev code and uncomment mail() line
 */
function sendEmail($to, $subject, $message) {
    
    // ========== DEVELOPMENT MODE ==========
    // Log email to file instead of sending
    $log_file = __DIR__ . '/email_log.txt';
    $log_entry = "========================================\n";
    $log_entry .= "Date: " . date('Y-m-d H:i:s') . "\n";
    $log_entry .= "To: " . $to . "\n";
    $log_entry .= "Subject: " . $subject . "\n";
    $log_entry .= "Message: " . strip_tags($message) . "\n";
    $log_entry .= "========================================\n\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
    
    // Return true to pretend success
    return true;
    
    // ========== PRODUCTION MODE ==========
    // Uncomment below for real sending, comment above dev code
    /*
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8" . "\r\n";
    $headers .= "From: MyShop <noreply@myshop.com>" . "\r\n";
    $headers .= "Reply-To: support@myshop.com" . "\r\n";
    
    return mail($to, $subject, $message, $headers);
    */
}

/**
 * Email template wrapper
 */
function emailTemplate($title, $body) {
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
            .email-container { max-width: 600px; margin: 0 auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
            .email-header { background: #4f46e5; color: white; padding: 25px; text-align: center; }
            .email-header h2 { margin: 0; font-size: 1.5rem; }
            .email-body { padding: 30px; color: #333; line-height: 1.6; }
            .email-footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 0.8rem; color: #777; border-top: 1px solid #eee; }
            .btn { display: inline-block; background: #4f46e5; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; margin: 15px 0; }
            .highlight { background: #fef3c7; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #f59e0b; }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h2>🛍️ MyShop</h2>
            </div>
            <div class="email-body">
                <h3>' . $title . '</h3>
                ' . $body . '
            </div>
            <div class="email-footer">
                <p>© ' . date('Y') . ' MyShop. All rights reserved.</p>
                <p>This is an automated email. Please do not reply directly.</p>
            </div>
        </div>
    </body>
    </html>';
}

/**
 * Send Order Confirmation Email
 */
function sendOrderConfirmation($to_email, $to_name, $order_id, $total, $payment_method) {
    $pm_labels = [
        'cod' => 'Cash on Delivery',
        'bank_transfer' => 'Bank Transfer',
        'jazzcash' => 'JazzCash',
        'easypaisa' => 'EasyPaisa'
    ];
    
    $body = '
        <p>Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
        <p>Thank you for your order! Your order has been confirmed.</p>
        
        <div class="highlight">
            <p><strong>Order ID:</strong> #' . $order_id . '</p>
            <p><strong>Total Amount:</strong> Rs ' . number_format($total, 2) . '</p>
            <p><strong>Payment Method:</strong> ' . ($pm_labels[$payment_method] ?? $payment_method) . '</p>
        </div>
        
        <p>You can track your order status by clicking the button below:</p>
        <p style="text-align: center;">
            <a href="http://localhost/ecommerce/order_details.php?id=' . $order_id . '" class="btn">📋 View Order</a>
        </p>
        
        <p>We will notify you when your order status changes.</p>
        <p>If you have any questions, contact us at <strong>support@myshop.com</strong></p>
    ';
    
    return sendEmail($to_email, 'Order Confirmed #' . $order_id . ' - MyShop', emailTemplate('🎉 Order Confirmed!', $body));
}

/**
 * Send Welcome Email
 */
function sendWelcomeEmail($to_email, $to_name) {
    $body = '
        <p>Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
        <p>Welcome to <strong>MyShop</strong>! 🎉</p>
        <p>We\'re excited to have you on board. Start shopping and discover amazing products at the best prices.</p>
        
        <p style="text-align: center;">
            <a href="http://localhost/ecommerce/products.php" class="btn">🛍️ Start Shopping</a>
        </p>
        
        <p><strong>What you get:</strong></p>
        <ul>
            <li>✅ Free shipping on orders above Rs 1000</li>
            <li>✅ Secure payment options</li>
            <li>✅ 7-day easy returns</li>
            <li>✅ 24/7 customer support</li>
        </ul>
        
        <p>Happy Shopping! 🛒</p>
    ';
    
    return sendEmail($to_email, 'Welcome to MyShop! 🎉', emailTemplate('Welcome to MyShop!', $body));
}

/**
 * Send Password Reset Email
 */
function sendPasswordResetEmail($to_email, $to_name, $reset_link) {
    $body = '
        <p>Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
        <p>We received a request to reset your password.</p>
        
        <p style="text-align: center; margin: 25px 0;">
            <a href="' . $reset_link . '" class="btn" style="background: #f59e0b;">🔒 Reset Password</a>
        </p>
        
        <div class="highlight">
            <p><strong>⚠️ Important:</strong></p>
            <p>This link will expire in 1 hour.</p>
            <p>If you didn\'t request this, ignore this email.</p>
        </div>
        
        <p>Or copy this link:</p>
        <p style="font-size: 0.85rem; word-break: break-all; color: #4f46e5;">' . $reset_link . '</p>
    ';
    
    return sendEmail($to_email, 'Password Reset - MyShop', emailTemplate('🔒 Reset Your Password', $body));
}

/**
 * Send Order Status Update Email
 */
function sendOrderStatusUpdate($to_email, $to_name, $order_id, $new_status) {
    $status_emojis = [
        'pending' => '⏳',
        'processing' => '🔄',
        'shipped' => '🚚',
        'delivered' => '✅',
        'cancelled' => '❌'
    ];
    
    $emoji = $status_emojis[$new_status] ?? '📋';
    $status_label = ucfirst($new_status);
    
    $body = '
        <p>Dear <strong>' . htmlspecialchars($to_name) . '</strong>,</p>
        <p>Your order status has been updated.</p>
        
        <div class="highlight">
            <p><strong>Order ID:</strong> #' . $order_id . '</p>
            <p><strong>New Status:</strong> ' . $emoji . ' ' . $status_label . '</p>
        </div>
        
        <p style="text-align: center;">
            <a href="http://localhost/ecommerce/order_details.php?id=' . $order_id . '" class="btn">📋 View Order</a>
        </p>
        
        <p>Thank you for shopping with us!</p>
    ';
    
    return sendEmail($to_email, 'Order #' . $order_id . ' - ' . $status_label . ' - MyShop', emailTemplate($emoji . ' Order Status Updated', $body));
}
?>