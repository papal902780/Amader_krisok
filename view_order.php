<?php
session_start();
include "db_connect.php";

if(isset($_GET['cancel'])){
    unset($_SESSION['order']);   // remove order
    session_destroy();           // exit session
    header("Location: dashboard.php"); // auto go to dashboard
    exit();
}

$order = $_SESSION['order'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
<title>My Order</title>
<style>
body{
    font-family:Arial;
    background:#f4f8f4;
}
.container{
    width:60%;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:8px;
}
.btn{
    display:inline-block;
    padding:10px 15px;
    margin:8px 5px;
    background:#2e7d32;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
.btn:hover{background:#1b5e20;}
.btn-danger{background:#c62828;}
.btn-danger:hover{background:#8e0000;}
.top-links{text-align:right;}
</style>
</head>
<body>

<div class="container">

<div class="top-links">
    <a href="dashboard.php" class="btn"> Home</a>
    <a href="fertilizer.php" class="btn"> Edit Order</a>
    <a href="view_order.php?cancel=true"
       class="btn btn-danger"
       onclick="return confirm('Are you sure to cancel this order?');">
        Cancel Order
    </a>
</div>

<h2> My Order Details</h2>

<?php if($order): ?>

<p><b>Name:</b> <?= htmlspecialchars($order['name']); ?></p>
<p><b>Address:</b> <?= htmlspecialchars($order['address']); ?></p>
<p><b>NID:</b> <?= htmlspecialchars($order['nid']); ?></p>
<p><b>Banking:</b> <?= htmlspecialchars($order['bank']); ?></p>
<p><b>Transaction ID:</b> <?= htmlspecialchars($order['transaction_id'] ?? 'N/A'); ?></p>

<h3> Ordered Products:</h3>

<?php 
$hasProducts = false;
echo "<ul>";
foreach($order['products'] as $productName => $data){
    if(isset($data['select']) && $data['qty']>0){
        echo "<li>" . htmlspecialchars($productName) . " - Quantity: " . htmlspecialchars($data['qty']) . "</li>";
        $hasProducts = true;
    }
}
echo "</ul>";

if(!$hasProducts){
    echo "<p> No products selected in this order.</p>";
}
?>

<?php else: ?>
<p> No active order found.</p>
<a href="fertilizer.php" class="btn"> Place New Order</a>
<?php endif; ?>

</div>

</body>
</html>
