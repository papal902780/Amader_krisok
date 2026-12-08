<?php
include 'db_connect.php';
$msg = "";
$showActions = false;

if(isset($_POST['submit'])){
    $name   = trim($_POST['name']);
    $phone  = trim($_POST['phone']);
    $email  = trim($_POST['email']);
    $bank   = $_POST['bank'];
    $amount = trim($_POST['amount']);
    $trxid  = trim($_POST['trxid']);

    if($name && $phone && $email && $bank && $amount && $trxid){
        // Insert into database
        $sql = "INSERT INTO donate (name, phone, email, bank, amount, trxid) 
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssds", $name, $phone, $email, $bank, $amount, $trxid);

        if($stmt->execute()){
            $msg = "<p class='success'>Donation submitted successfully!</p>";
            $showActions = true;
        }else{
            $msg = "<p class='error'>Database error: ".$stmt->error."</p>";
        }

        $stmt->close();
    } else {
        $msg = "<p class='error'>Something went wrong. Please fill all fields.</p>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Donate</title>

<style>
body{
    font-family: Arial;
    background:#f2f4f7;
}

.container{
    width:400px;
    margin:80px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

h3{text-align:center;}

input, select{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

.submit-btn{
    background:#007bff;
    color:#fff;
    border:none;
    padding:10px;
    width:100%;
    cursor:pointer;
    font-weight:bold;
}

.cancel-btn, .dash-btn{
    display:block;
    text-align:center;
    margin-top:10px;
    padding:10px;
    text-decoration:none;
    font-weight:bold;
    border-radius:5px;
}

.cancel-btn{
    background:#dc3545;
    color:#fff;
}

.dash-btn{
    background:#28a745;
    color:#fff;
}

.success{color:green;font-weight:bold;text-align:center;}
.error{color:red;font-weight:bold;text-align:center;}
</style>
</head>

<body>

<div class="container">
    <h3>Donate Now</h3>

    <?= $msg ?>

    <?php if(!$showActions): ?>
    <form method="post">
        <input type="text" name="name" placeholder="Your Name">
        <input type="text" name="phone" placeholder="Your Phone">
        <input type="email" name="email" placeholder="Your Email">

        <select name="bank">
            <option value="">Select Banking System</option>
            <option value="Bkash">Bkash</option>
            <option value="Nagad">Nagad</option>
            <option value="Rocket">Rocket</option>
        </select>

        <input type="text" value="sent money for(01723085830)" readonly>

        <input type="number" name="amount" placeholder="Amount (Taka)">
        <input type="text" name="trxid" placeholder="Transaction ID">

        <button type="submit" name="submit" class="submit-btn">Submit</button>
    </form>
    <?php endif; ?>

    <!-- After submit options -->
    <?php if($showActions): ?>
        <a href="dashboard.php" class="dash-btn">Go to Dashboard</a>
    <?php endif; ?>

    <a href="dashboard.php" class="cancel-btn">Cancel</a>
</div>

</body>
</html>
