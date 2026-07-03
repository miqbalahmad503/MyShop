<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
?>
<?php
session_start();

if(isset($_GET['action']) && isset($_GET['id'])) {

    $product_id = $_GET['id'];
    $action = $_GET['action'];

    if(isset($_SESSION['cart'][$product_id])) {

        // Increase quantity
        if($action == "increase") {
            $_SESSION['cart'][$product_id]++;
        }

        // Decrease quantity
        elseif($action == "decrease") {
            $_SESSION['cart'][$product_id]--;

            // Agar quantity 0 ho jaye to remove
            if($_SESSION['cart'][$product_id] <= 0) {
                unset($_SESSION['cart'][$product_id]);
            }
        }

        // Remove item
        elseif($action == "remove") {
            unset($_SESSION['cart'][$product_id]);
        }
    }
}

// wapas cart page pe
header("Location: cart.php");
exit();
?>