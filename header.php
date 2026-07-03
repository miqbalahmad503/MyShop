<?php
// header.php

// Session optional start (safe)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ========== BASE URL SET KARO ==========
// Agar project folder ka naam 'ecommerce' hai to '/ecommerce' rakho
// Agar localhost ke root mein directly hain to '/' ya '' rakho
$base_url = '';  // <-- Yahan apna folder name likho
// =====================================

// cart count (total quantities)
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}

$isLoggedIn = isset($_SESSION['user_id']);
$userName   = $_SESSION['user_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Online Shopping</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS (root se link) -->
    <link rel="stylesheet" href="<?php echo $base_url; ?>/style.css?v=3.0">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
  <div class="container">

    <!-- Logo -->
   <a class="navbar-brand d-flex align-items-center" href="<?php echo $base_url; ?>/index.php" style="text-decoration: none;">
    <!-- Logo Icon (SVG Shopping Bag) -->
    <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg">
        <!-- Gradient Circle -->
        <circle cx="21" cy="21" r="21" fill="url(#logoGrad)"/>
        <!-- Shopping Bag -->
        <path d="M12 17L16 10H26L30 17M12 17V31C12 32.1 12.9 33 14 33H28C29.1 33 30 32.1 30 31V17M12 17H30" 
              stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M17 21V23C17 25.2 18.8 27 21 27C23.2 27 25 25.2 25 23V21" 
              stroke="white" stroke-width="2.2" stroke-linecap="round"/>
        <!-- Gradient Definition -->
        <defs>
            <linearGradient id="logoGrad" x1="0" y1="0" x2="42" y2="42">
                <stop offset="0%" stop-color="#8409dc"/>
                <stop offset="100%" stop-color="#a855f7"/>
            </linearGradient>
        </defs>
    </svg>
    
    <!-- Brand Name -->
    <span class="ms-2 fw-bold" style="
        font-size: 1.8rem; 
        font-weight: 800; 
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -0.5px;
    ">MyShop</span>
</a>

    <!-- Mobile Toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" 
            aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto d-flex align-items-center gap-2">

            <!-- Home -->
            <li class="nav-item">
                <a href="<?php echo $base_url; ?>/index.php" class="btn btn-outline-primary btn-sm">
                     Home
                </a>
            </li>

            <!-- Products -->
            <li class="nav-item">
                <a href="<?php echo $base_url; ?>/products.php" class="btn btn-outline-primary btn-sm">
                     Products
                </a>
            </li>

            <!-- Cart -->
            <li class="nav-item">
                <a href="<?php echo $base_url; ?>/cart.php" class="btn btn-warning btn-sm position-relative">
                    🛒 Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="badge rounded-pill bg-danger" style="position: absolute; top: -8px; right: -8px; font-size: 0.65rem;">
                            <?php echo (int)$cartCount; ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li>

            <?php if ($isLoggedIn): ?>
                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" 
                            id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        👤 <?php echo htmlspecialchars($userName); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="<?php echo $base_url; ?>/user/dashboard.php">
                                 Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo $base_url; ?>/user/my_orders.php">
                                 My Orders
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo $base_url; ?>/user/profile.php">
                                 My Profile
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?php echo $base_url; ?>/logout.php">
                                 Logout
                            </a>
                        </li>
                    </ul>
                </li>
            <?php else: ?>
                <!-- Guest Buttons -->
                <li class="nav-item">
                    <a href="<?php echo $base_url; ?>/login.php" class="btn btn-outline-primary btn-sm">
                         Login
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo $base_url; ?>/signup.php" class="btn btn-primary btn-sm">
                         Sign Up
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </div>

  </div>
</nav>

<!-- Main Content Wrapper -->
<div style="min-height: calc(100vh - 75px - 250px);">