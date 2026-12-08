<?php
include 'db_connect.php';

$success = false;
$error = "";

if(isset($_POST['submit'])){
    $farmer_name = trim($_POST['farmer_name']);
    $crop_name   = trim($_POST['crop_name']);
    $quantity    = trim($_POST['quantity']);
    $pickup_date = $_POST['pickup_date'];
    $phone       = trim($_POST['phone']);
    $address     = trim($_POST['address']);

    if($farmer_name && $crop_name && $quantity && $pickup_date && $phone && $address){

        $sql = "INSERT INTO sell
        (farmer_name, crop_name, quantity, pickup_date, phone, address, status)
        VALUES (?, ?, ?, ?, ?, ?, 'Pending')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssss",
            $farmer_name,
            $crop_name,
            $quantity,
            $pickup_date,
            $phone,
            $address
        );

        if($stmt->execute()){
            $success = true;
        }else{
            $error = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }else{
        $error = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Crop Pickup Application</title>
    <style>
        body{
            font-family: Arial;
            background:#f2f4f7;
        }
        .container{
            width:420px;
            margin:60px auto;
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
            text-align:center;
        }
        input, button{
            width:100%;
            padding:10px;
            margin:8px 0;
        }
        button{
            background:#28a745;
            color:#fff;
            border:none;
            font-weight:bold;
            cursor:pointer;
        }
        .success{
            color:green;
            font-weight:bold;
        }
        .error{
            color:red;
            font-weight:bold;
        }
        a{
            display:inline-block;
            margin-top:15px;
            text-decoration:none;
            background:#007bff;
            color:#fff;
            padding:10px 15px;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="container">

<?php if($success): ?>
    <h3 class="success">Application Submitted Successfully</h3>
    <p>Company will contact you and send a vehicle on the selected date.</p>
    <a href="dashboard.php">Go to Dashboard</a>

<?php else: ?>
    <h3>Apply for Crop Pickup</h3>

    <?php if($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="farmer_name" placeholder="Farmer Name">
        <input type="text" name="crop_name" placeholder="Crop Name">
        <input type="text" name="quantity" placeholder="Quantity (kg / ton)">
        <input type="date" name="pickup_date">
        <input type="text" name="phone" placeholder="Phone Number">
        <input type="text" name="address" placeholder="Full Address">
        <button type="submit" name="submit">Submit Application</button>
    </form>
<?php endif; ?>

</div>

</body>
</html>
