<?php
include("config.php");

$query = "SELECT * FROM orders ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<h2>All Orders</h2>

<?php while($order = mysqli_fetch_assoc($result)) { ?>

    <div style="border:1px solid black; padding:10px; margin:10px;">
        <h3>Order ID: <?php echo $order['id']; ?></h3>
        <p>User ID: <?php echo $order['user_id']; ?></p>
        <p>Total Price: <?php echo $order['total_price']; ?></p>
        <p>Date: <?php echo $order['created_at']; ?></p>

        <a href="order_details.php?id=<?php echo $order['id']; ?>">
            <button>View Details</button>
        </a>
    </div>

<?php } ?>