<?php
session_start();
require_once "config.php";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log file
$log_file = __DIR__ . '/review_debug_log.txt';

// Must be logged in
if(!isset($_SESSION['user_id'])) {
    $log = date('Y-m-d H:i:s') . " | ERROR: Not logged in\n";
    file_put_contents($log_file, $log, FILE_APPEND);
    header("Location: login.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Log POST data
    $log = "========================================\n";
    $log .= date('Y-m-d H:i:s') . "\n";
    $log .= "POST Data: " . print_r($_POST, true) . "\n";
    $log .= "Session User ID: " . $_SESSION['user_id'] . "\n";
    
    $user_id = (int)$_SESSION['user_id'];
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $review_text = trim($_POST['review_text'] ?? '');

    $log .= "User ID: $user_id\n";
    $log .= "Product ID: $product_id\n";
    $log .= "Rating: $rating\n";
    $log .= "Review Text: $review_text\n";

    if($product_id <= 0 || $rating < 1 || $rating > 5) {
        $log .= "ERROR: Invalid data - Product: $product_id, Rating: $rating\n";
        file_put_contents($log_file, $log, FILE_APPEND);
        header("Location: product_detail.php?id=$product_id&error=invalid_review");
        exit();
    }

    // Check if user already reviewed this product
    $check = mysqli_prepare($conn, "SELECT id FROM reviews WHERE product_id = ? AND user_id = ? LIMIT 1");
    
    if(!$check) {
        $log .= "ERROR: Prepare failed - " . mysqli_error($conn) . "\n";
        file_put_contents($log_file, $log, FILE_APPEND);
        header("Location: product_detail.php?id=$product_id&error=review_failed");
        exit();
    }
    
    mysqli_stmt_bind_param($check, "ii", $product_id, $user_id);
    mysqli_stmt_execute($check);
    $checkRes = mysqli_stmt_get_result($check);
    $already_reviewed = ($checkRes && mysqli_fetch_assoc($checkRes)) ? true : false;
    mysqli_stmt_close($check);

    $log .= "Already Reviewed: " . ($already_reviewed ? 'YES' : 'NO') . "\n";

    if($already_reviewed) {
        $log .= "ERROR: User already reviewed\n";
        file_put_contents($log_file, $log, FILE_APPEND);
        header("Location: product_detail.php?id=$product_id&error=already_reviewed");
        exit();
    }

    // Insert review
    $stmt = mysqli_prepare($conn, "INSERT INTO reviews (product_id, user_id, rating, review_text) VALUES (?, ?, ?, ?)");
    
    if(!$stmt) {
        $log .= "ERROR: Prepare insert failed - " . mysqli_error($conn) . "\n";
        file_put_contents($log_file, $log, FILE_APPEND);
        header("Location: product_detail.php?id=$product_id&error=review_failed");
        exit();
    }
    
    mysqli_stmt_bind_param($stmt, "iiis", $product_id, $user_id, $rating, $review_text);

    if(mysqli_stmt_execute($stmt)) {
        $log .= "SUCCESS: Review inserted! Affected rows: " . mysqli_stmt_affected_rows($stmt) . "\n";
        file_put_contents($log_file, $log, FILE_APPEND);
        mysqli_stmt_close($stmt);
        header("Location: product_detail.php?id=$product_id&message=review_added");
        exit();
    } else {
        $error = mysqli_error($conn);
        $log .= "ERROR: Insert failed - " . $error . "\n";
        $log .= "SQL Error No: " . mysqli_errno($conn) . "\n";
        file_put_contents($log_file, $log, FILE_APPEND);
        mysqli_stmt_close($stmt);
        header("Location: product_detail.php?id=$product_id&error=review_failed&msg=" . urlencode($error));
        exit();
    }

} else {
    // Not POST request
    $log = date('Y-m-d H:i:s') . " | ERROR: Not POST request\n";
    file_put_contents($log_file, $log, FILE_APPEND);
    header("Location: index.php");
    exit();
}
?>