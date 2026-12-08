<?php
session_start();
include "db_connect.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Farmer Info
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $nid = mysqli_real_escape_string($conn, $_POST['nid']);
    $bank = mysqli_real_escape_string($conn, $_POST['bank']);
    $transaction_id = mysqli_real_escape_string($conn, $_POST['transaction_id']);

    // Products array
    $products = $_POST['product'] ?? [];

    $inserted = false;

    foreach($products as $productName => $data){

        if(isset($data['select']) && !empty($data['qty'])){

            $productName = mysqli_real_escape_string($conn, $productName);
            $qty = (int)$data['qty'];

            $sql = "INSERT INTO fertilizer
            (farmer_name, address, nid, bank, transaction_id, product_name, quantity)
            VALUES
            ('$name','$address','$nid','$bank','$transaction_id','$productName','$qty')";

            if(mysqli_query($conn, $sql)){
                $inserted = true;
            }else{
                die("Database Error: " . mysqli_error($conn));
            }
        }
    }

    if($inserted){
        echo "<div style='text-align:center; font-family:Arial'>";
        echo "<h2 style='color:green'> Order Successfully Stored in Database</h2>";
        echo "<a href='view_order.php' style='margin:10px;display:inline-block'>View My Order</a><br>";
        echo "<a href='dashboard.php'> Go to Dashboard</a>";
        echo "</div>";
    }else{
        echo "<h3 style='color:red; text-align:center'> No product selected</h3>";
        echo "<div style='text-align:center'><a href='fertilizer.php'>Back to Order</a></div>";
    }
}
?>
