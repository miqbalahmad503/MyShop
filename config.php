<?php
// config.php
// Database configuration
define('DB_HOST', 'sql208.infinityfree.com');   // apna actual host
define('DB_USER', 'if0_42068729');   // apna database username
define('DB_PASS', 'Miqbal5035');      // apna password
define('DB_NAME', 'if0_42068729_ecommerce11'); // apna database name

// Error reporting - Development mein ON, Production mein OFF
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8 (for Urdu/Hindi support bhi)
mysqli_set_charset($conn, "utf8mb4");
?>