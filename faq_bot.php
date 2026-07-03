<?php
// faq_bot.php - Advanced FAQ Bot with DB Integration
header('Content-Type: application/json');

require_once "config.php";

$input = json_decode(file_get_contents('php://input'), true);
$message = strtolower(trim($input['message'] ?? ''));

// ========== INTENT DETECTION ==========
$intent = 'fallback';
$params = [];

// Greeting
if (preg_match('/\b(hi|hello|hey|salam|aslam|assalam|good morning|good evening|howdy)\b/i', $message)) {
    $intent = 'greeting';
}

// Order status - if contains order number like #123
if (preg_match('/#(\d+)/', $message, $matches)) {
    $intent = 'order_status';
    $params['order_id'] = (int)$matches[1];
} elseif (preg_match('/\b(order|track|status)\b.*\b(id|number|#)\b/i', $message)) {
    $intent = 'ask_order_id';
}

// Product search
if (preg_match('/\b(product|item|price|detail|tell me about|info)\b/i', $message)) {
    $intent = 'ask_product';
}

// Shipping
if (preg_match('/\b(shipping|delivery|ship|deliver|time|how long)\b/i', $message)) {
    $intent = 'shipping';
}

// Payment
if (preg_match('/\b(payment|pay|jazzcash|easypaisa|bank|cod|cash)\b/i', $message)) {
    $intent = 'payment';
}

// Return/Refund
if (preg_match('/\b(return|refund|exchange|cancel order)\b/i', $message)) {
    $intent = 'return_policy';
}

// Contact
if (preg_match('/\b(contact|support|email|phone|call|number)\b/i', $message)) {
    $intent = 'contact';
}

// Discount/Coupon
if (preg_match('/\b(discount|coupon|promo|offer|sale)\b/i', $message)) {
    $intent = 'discount';
}

// Stock
if (preg_match('/\b(stock|available|availability)\b/i', $message)) {
    $intent = 'stock_info';
}

// Help
if (preg_match('/\b(help|what can you do|commands)\b/i', $message)) {
    $intent = 'help';
}

// ========== PROCESS INTENT ==========
$reply = '';

switch ($intent) {
    case 'greeting':
        $replies = [
            "Hello! 👋 How can I assist you today? You can ask me about:\n- Order status (type #orderid)\n- Shipping info\n- Payment methods\n- Product details",
            "Hi there! 😊 I'm MyShop Assistant. What would you like to know?",
            "Hey! How can I help you shop better today? 🛍️"
        ];
        $reply = $replies[array_rand($replies)];
        break;

    case 'order_status':
        $order_id = $params['order_id'];
        $stmt = mysqli_prepare($conn, "SELECT status, total_price, payment_status FROM orders WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "i", $order_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $order = $res ? mysqli_fetch_assoc($res) : null;
        mysqli_stmt_close($stmt);

        if ($order) {
            $emoji = ['pending' => '⏳', 'processing' => '🔄', 'shipped' => '🚚', 'delivered' => '✅', 'cancelled' => '❌'];
            $status_emoji = $emoji[$order['status']] ?? '📋';
            $reply = "Order #$order_id: $status_emoji " . ucfirst($order['status']) . "\n";
            $reply .= "Total: Rs " . number_format($order['total_price'], 2) . "\n";
            $reply .= "Payment: " . ucfirst($order['payment_status']);
        } else {
            $reply = "❌ Order #$order_id not found. Please check the order ID and try again.";
        }
        break;

    case 'ask_order_id':
        $reply = "📝 Please provide your Order ID (e.g., #123) to check status. You can find it in your 'My Orders' dashboard.";
        break;

    case 'ask_product':
        // Extract product name after the word "about" or "info"
        $product_name = '';
        if (preg_match('/(?:about|info|details?)\s+(.+)/i', $message, $m)) {
            $product_name = trim($m[1]);
        } else {
            // Take last words as possible product name
            $words = explode(' ', $message);
            $product_name = implode(' ', array_slice($words, -3));
        }
        
        if (!empty($product_name)) {
            $stmt = mysqli_prepare($conn, "SELECT name, price, discount_percent, stock, description FROM products WHERE name LIKE ? LIMIT 1");
            $search = "%$product_name%";
            mysqli_stmt_bind_param($stmt, "s", $search);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);
            $product = $res ? mysqli_fetch_assoc($res) : null;
            mysqli_stmt_close($stmt);

            if ($product) {
                $price = $product['price'];
                $discount = $product['discount_percent'];
                if ($discount > 0) {
                    $discounted = $price - ($price * $discount / 100);
                    $reply = "🔍 *{$product['name']}*\n💰 Rs " . number_format($discounted, 2) . " (-$discount%)\n📦 Stock: " . $product['stock'] . "\n📋 " . substr($product['description'], 0, 100) . "...";
                } else {
                    $reply = "🔍 *{$product['name']}*\n💰 Rs " . number_format($price, 2) . "\n📦 Stock: " . $product['stock'] . "\n📋 " . substr($product['description'], 0, 100) . "...";
                }
            } else {
                $reply = "🤔 I couldn't find a product matching \"$product_name\". Try browsing the products page or give me a more specific name.";
            }
        } else {
            $reply = "What product are you looking for? Tell me a name and I'll find it!";
        }
        break;

    case 'shipping':
        $reply = " Free shipping on orders above Rs 1,000!\n Standard delivery: 3-5 business days.\n📍 We deliver all over Pakistan.";
        break;

    case 'payment':
        $reply = "💳 We accept:\n- Cash on Delivery (COD)\n- JazzCash\n- EasyPaisa\n- Bank Transfer (HBL)\nAll transactions are secure.";
        break;

    case 'return_policy':
        $reply = "🔄 7-day return policy.\n📦 Items must be unused and in original packaging.\n📧 Contact support@myshop.com to initiate a return.";
        break;

    case 'contact':
        $reply = "📞 Customer Support:\nPhone: +92 300 1234567\nEmail: support@myshop.com\n⏰ Available 24/7";
        break;

    case 'discount':
        $reply = "🏷️ We regularly offer discounts on many products. Look for the red 'OFF' badge on product cards. Also check the homepage for featured deals!";
        break;

    case 'stock_info':
        $reply = " Stock status is displayed on each product page. You'll see 'In Stock', 'Only X left', or 'Out of Stock'.";
        break;

    case 'help':
        $reply = " I can help with:\n• Order status (type #123)\n• Shipping info\n• Payment methods\n• Product details (type 'about product name')\n• Return policy\n• Contact info\nJust ask!";
        break;

    default:
        $reply = "I didn't quite understand that. Try asking about:\n- Order #123\n- Shipping\n- Payment\n- Returns\n- Contact\nOr type 'help' for more options.";
        break;
}

echo json_encode(['reply' => $reply]);
?>