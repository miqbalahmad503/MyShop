<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.php";

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Cart must not be empty
if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$cart = $_SESSION['cart'];

// Fetch user details
$userStmt = mysqli_prepare($conn, "SELECT name, email FROM users WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($userStmt, "i", $user_id);
mysqli_stmt_execute($userStmt);
$userRes = mysqli_stmt_get_result($userStmt);
$user = $userRes ? mysqli_fetch_assoc($userRes) : null;
mysqli_stmt_close($userStmt);

$error = '';
$success = false;
$order_id = 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $transaction_id = trim($_POST['transaction_id'] ?? '');

    // Validation
    $errors = [];
    
    if (empty($name)) $errors[] = "Full name is required.";
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (empty($address)) $errors[] = "Address is required.";
    if (empty($city)) $errors[] = "City is required.";
    
    $allowed_payments = ['cod', 'bank_transfer', 'jazzcash', 'easypaisa'];
    if (!in_array($payment_method, $allowed_payments)) {
        $errors[] = "Invalid payment method.";
    }

    if (in_array($payment_method, ['jazzcash', 'easypaisa', 'bank_transfer']) && empty($transaction_id)) {
        $errors[] = "Transaction ID is required for this payment method.";
    }

    if (empty($errors)) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            mysqli_begin_transaction($conn);

            // Calculate total using discounted prices and validate stock
            $total = 0.0;
            $stock_errors = [];
            
            // This statement will be reused for each product
            $productCheckStmt = mysqli_prepare($conn, 
                "SELECT price, discount_percent, stock, name FROM products WHERE id = ? LIMIT 1"
            );

            foreach ($cart as $product_id => $qty) {
                $product_id = (int)$product_id;
                $qty = (int)$qty;
                if ($qty <= 0) continue;

                mysqli_stmt_bind_param($productCheckStmt, "i", $product_id);
                mysqli_stmt_execute($productCheckStmt);
                $res = mysqli_stmt_get_result($productCheckStmt);
                $row = $res ? mysqli_fetch_assoc($res) : null;

                if (!$row) {
                    throw new Exception("Product not found (ID: {$product_id})");
                }

                // Stock validation
                if ($qty > $row['stock']) {
                    $stock_errors[] = "{$row['name']} - Only {$row['stock']} available (You requested: {$qty})";
                }

                // Calculate discounted price
                $original_price = (float)$row['price'];
                $discount_percent = (int)($row['discount_percent'] ?? 0);
                $discounted_price = $original_price;
                if ($discount_percent > 0) {
                    $discounted_price = $original_price - ($original_price * $discount_percent / 100);
                }

                $total += $discounted_price * $qty;
            }
            mysqli_stmt_close($productCheckStmt);

            if (!empty($stock_errors)) {
                throw new Exception("Stock issue: " . implode(" | ", $stock_errors));
            }

            if ($total <= 0) {
                throw new Exception("Cart total is invalid.");
            }

            // Shipping address as JSON
            $shipping = json_encode([
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'city' => $city
            ], JSON_UNESCAPED_UNICODE);

            $payment_status = 'pending';

            // Insert order
            $orderStmt = mysqli_prepare(
                $conn,
                "INSERT INTO orders (user_id, total_price, payment_method, payment_status, transaction_id, shipping_address, customer_phone, status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')"
            );
            $null_txn = !empty($transaction_id) ? $transaction_id : null;
            mysqli_stmt_bind_param($orderStmt, "idsssss", 
                $user_id, $total, $payment_method, $payment_status, $null_txn, $shipping, $phone
            );
            mysqli_stmt_execute($orderStmt);
            $order_id = mysqli_insert_id($conn);
            mysqli_stmt_close($orderStmt);

            // Insert order items + Decrease stock
            $itemStmt = mysqli_prepare(
                $conn,
                "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)"
            );

            // Get product price & discount again for order_items
            $priceStmt = mysqli_prepare($conn, 
                "SELECT price, discount_percent FROM products WHERE id = ? LIMIT 1"
            );
            
            // Stock decrease statement
            $stockStmt = mysqli_prepare($conn, 
                "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?"
            );

            foreach ($cart as $product_id => $qty) {
                $product_id = (int)$product_id;
                $qty = (int)$qty;
                if ($qty <= 0) continue;

                // Get product price & discount
                mysqli_stmt_bind_param($priceStmt, "i", $product_id);
                mysqli_stmt_execute($priceStmt);
                $res = mysqli_stmt_get_result($priceStmt);
                $row = $res ? mysqli_fetch_assoc($res) : null;

                if (!$row) {
                    throw new Exception("Product not found (ID: {$product_id})");
                }

                $original_price = (float)$row['price'];
                $discount_percent = (int)($row['discount_percent'] ?? 0);
                $discounted_price = $original_price;
                if ($discount_percent > 0) {
                    $discounted_price = $original_price - ($original_price * $discount_percent / 100);
                }

                // Insert order item with DISCOUNTED price
                mysqli_stmt_bind_param($itemStmt, "iiid", $order_id, $product_id, $qty, $discounted_price);
                mysqli_stmt_execute($itemStmt);
                
                // Decrease stock
                mysqli_stmt_bind_param($stockStmt, "iii", $qty, $product_id, $qty);
                mysqli_stmt_execute($stockStmt);
            }

            mysqli_stmt_close($priceStmt);
            mysqli_stmt_close($itemStmt);
            mysqli_stmt_close($stockStmt);

            // Commit transaction
            mysqli_commit($conn);

            // Clear cart
            unset($_SESSION['cart']);
            $success = true;

            // Send order confirmation email
            require_once "send_email.php";
            sendOrderConfirmation($user['email'], $user['name'], $order_id, $total, $payment_method);

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    } else {
        $error = implode("<br>", $errors);
    }
}

include "header.php";
?>

<div class="container mt-4 mb-5">
    
    <?php if ($success): ?>
        <!-- Success Section -->
        <div class="text-center py-5" data-aos="zoom-in">
            
            <!-- Animated Checkmark -->
            <div class="mb-4">
                <div style="width: 100px; height: 100px; background: #10b981; border-radius: 50%; 
                            display: inline-flex; align-items: center; justify-content: center;
                            animation: successPulse 2s infinite;">
                    <span style="font-size: 3.5rem; color: white;">✓</span>
                </div>
            </div>
            
            <h2 class="fw-bold text-success">🎉 Order Placed Successfully!</h2>
            <p class="lead mt-2">Thank you for your order!</p>
            
            <!-- Order ID Highlight -->
            <div class="my-3">
                <span class="text-muted">Your Order ID:</span><br>
                <strong class="fs-2 text-dark">#<?php echo $order_id; ?></strong>
            </div>
            
            <p class="text-muted mb-4">We will process your order soon. You can track your order status anytime.</p>

            <!-- Next Steps -->
            <div class="card shadow-sm mb-4 mx-auto" style="max-width: 500px; text-align: left;" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">📋 What happens next?</h6>
                    <div class="d-flex gap-3 mb-2">
                        <span style="font-size: 1.3rem;">1️⃣</span>
                        <div>
                            <strong>Order Confirmed</strong>
                            <p class="text-muted small mb-0">We've received your order.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mb-2">
                        <span style="font-size: 1.3rem;">2️⃣</span>
                        <div>
                            <strong>Processing</strong>
                            <p class="text-muted small mb-0">Items will be packed soon.</p>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <span style="font-size: 1.3rem;">3️⃣</span>
                        <div>
                            <strong>Delivered</strong>
                            <p class="text-muted small mb-0">Delivered to your doorstep.</p>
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

        <style>
        @keyframes successPulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4); }
            50% { box-shadow: 0 0 0 25px rgba(16, 185, 129, 0); }
        }
        </style>

    <?php else: ?>
        <!-- Checkout Form -->
        <h2 class="fw-bold mb-4">💳 Checkout</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" id="checkoutForm">
            <div class="row g-4">
                
                <!-- Left Column - Order Summary -->
                <div class="col-lg-5">
                    <div class="card shadow-sm">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">📦 Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <?php
                            $total = 0;
                            foreach ($cart as $pid => $qty):
                                $pRes = mysqli_query($conn, "SELECT name, price, discount_percent, stock FROM products WHERE id = " . (int)$pid);
                                $product = mysqli_fetch_assoc($pRes);
                                if ($product):
                                    // Calculate discounted price for display
                                    $original_price = $product['price'];
                                    $discount_percent = $product['discount_percent'] ?? 0;
                                    $discounted_price = $original_price;
                                    if ($discount_percent > 0) {
                                        $discounted_price = $original_price - ($original_price * $discount_percent / 100);
                                    }
                                    $subtotal = $discounted_price * $qty;
                                    $total += $subtotal;
                            ?>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom">
                                <div>
                                    <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                    <br><small class="text-muted">Qty: <?php echo $qty; ?></small>
                                    <?php if($discount_percent > 0): ?>
                                        <br><small class="text-danger">Price: Rs <?php echo number_format($discounted_price, 2); ?> (-<?php echo $discount_percent; ?>%)</small>
                                    <?php endif; ?>
                                    <?php if($qty > $product['stock']): ?>
                                        <br><small class="text-danger">⚠️ Only <?php echo $product['stock']; ?> available!</small>
                                    <?php endif; ?>
                                </div>
                                <div class="text-end">
                                    <strong>Rs <?php echo number_format($subtotal, 2); ?></strong>
                                </div>
                            </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                            <div class="d-flex justify-content-between mt-3 pt-2 border-top">
                                <h5 class="fw-bold">Total</h5>
                                <h5 class="fw-bold text-primary">Rs <?php echo number_format($total, 2); ?></h5>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Shipping & Payment -->
                <div class="col-lg-7">
                    
                    <!-- Shipping Address -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">📍 Shipping Address</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <input type="text" name="full_name" class="form-control" 
                                           value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone Number *</label>
                                    <input type="tel" name="phone" class="form-control" 
                                           placeholder="03XX-XXXXXXX" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Address *</label>
                                    <textarea name="address" class="form-control" rows="2" 
                                              placeholder="House #, Street, Area" required></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">City *</label>
                                    <select name="city" class="form-select" required>
                                        <option value="">Select City</option>
                                        <option value="Karachi">Karachi</option>
                                        <option value="Lahore">Lahore</option>
                                        <option value="Islamabad">Islamabad</option>
                                        <option value="Rawalpindi">Rawalpindi</option>
                                        <option value="Peshawar">Peshawar</option>
                                        <option value="Quetta">Quetta</option>
                                        <option value="Multan">Multan</option>
                                        <option value="Faisalabad">Faisalabad</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">💳 Payment Method</h5>
                        </div>
                        <div class="card-body">
                            
                            <div class="form-check mb-3 p-3 border rounded payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       value="cod" id="cod" checked onchange="toggleTxnField()">
                                <label class="form-check-label w-100" for="cod">
                                    <strong>🏠 Cash on Delivery</strong>
                                    <br><small class="text-muted">Pay when you receive your order</small>
                                </label>
                            </div>

                            <div class="form-check mb-3 p-3 border rounded payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       value="bank_transfer" id="bank" onchange="toggleTxnField()">
                                <label class="form-check-label w-100" for="bank">
                                    <strong>🏦 Bank Transfer</strong>
                                    <br><small class="text-muted">Transfer to our bank account</small>
                                </label>
                                <div class="bank-details mt-2 p-3 bg-light rounded" style="display:none;">
                                    <small><strong>Bank:</strong> HBL<br>
                                    <strong>Account:</strong> 1234-5678-9012-3456<br>
                                    <strong>Title:</strong> MyShop Pvt Ltd</small>
                                </div>
                            </div>

                            <div class="form-check mb-3 p-3 border rounded payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       value="jazzcash" id="jazzcash" onchange="toggleTxnField()">
                                <label class="form-check-label w-100" for="jazzcash">
                                    <strong>📱 JazzCash</strong>
                                    <br><small class="text-muted">Send payment to our JazzCash account</small>
                                </label>
                                <div class="wallet-details mt-2 p-3 bg-light rounded" style="display:none;">
                                    <small><strong>JazzCash #:</strong> 0300-1234567<br>
                                    <strong>Title:</strong> MyShop</small>
                                </div>
                            </div>

                            <div class="form-check mb-3 p-3 border rounded payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       value="easypaisa" id="easypaisa" onchange="toggleTxnField()">
                                <label class="form-check-label w-100" for="easypaisa">
                                    <strong>📱 EasyPaisa</strong>
                                    <br><small class="text-muted">Send payment to our EasyPaisa account</small>
                                </label>
                                <div class="wallet-details mt-2 p-3 bg-light rounded" style="display:none;">
                                    <small><strong>EasyPaisa #:</strong> 0345-1234567<br>
                                    <strong>Title:</strong> MyShop</small>
                                </div>
                            </div>

                            <div id="txnField" class="mt-3" style="display:none;">
                                <label class="form-label fw-bold">📝 Transaction ID *</label>
                                <input type="text" name="transaction_id" class="form-control" 
                                       placeholder="Enter transaction ID">
                                <small class="text-muted">Enter the transaction reference after sending payment</small>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold shadow">
                        ✅ Place Order - Rs <?php echo number_format($total, 2); ?>
                    </button>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
function toggleTxnField() {
    const selected = document.querySelector('input[name="payment_method"]:checked');
    const txnField = document.getElementById('txnField');
    const bankDetails = document.querySelectorAll('.bank-details');
    const walletDetails = document.querySelectorAll('.wallet-details');
    
    bankDetails.forEach(el => el.style.display = 'none');
    walletDetails.forEach(el => el.style.display = 'none');
    
    if (selected) {
        txnField.style.display = (selected.value === 'cod') ? 'none' : 'block';
        
        if (selected.value === 'bank_transfer') {
            const bankDiv = selected.closest('.payment-option').querySelector('.bank-details');
            if (bankDiv) bankDiv.style.display = 'block';
        }
        
        if (selected.value === 'jazzcash' || selected.value === 'easypaisa') {
            const walletDiv = selected.closest('.payment-option').querySelector('.wallet-details');
            if (walletDiv) walletDiv.style.display = 'block';
        }
    }
}

document.addEventListener('DOMContentLoaded', toggleTxnField);
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 700, once: true });</script>

<style>
.payment-option {
    cursor: pointer;
    transition: all 0.3s ease;
}
.payment-option:hover {
    background-color: #f8f9fa;
    border-color: #4f46e5 !important;
}
.payment-option:has(input:checked) {
    background-color: #eef2ff;
    border-color: #4f46e5 !important;
    border-width: 2px !important;
}
</style>

<?php include "footer.php"; ?>