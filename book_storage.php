<?php
session_start();
include('db_connect.php');

// ইউজার লগইন না থাকলে লগইন পেজে রিডাইরেক্ট (যদি সেশন ট্র্যাক করতে চান)
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];
$message = "";

if (isset($_GET['storage_id'])) {
    $storage_id = intval($_GET['storage_id']);
    
    // Prepared Statement ব্যবহার করে স্টোরেজের নাম ও ফাঁকা জায়গা বের করা
    $store_stmt = mysqli_prepare($conn, "SELECT storage_name, available_capacity FROM cold_storages WHERE id = ?");
    mysqli_stmt_bind_param($store_stmt, "i", $storage_id);
    mysqli_stmt_execute($store_stmt);
    $store_result = mysqli_stmt_get_result($store_stmt);
    $store_data = mysqli_fetch_assoc($store_result);

    if (!$store_data) {
        header("Location: store_details.php");
        exit();
    }
} else {
    header("Location: store_details.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $farmer_name = trim($_POST['farmer_name']);
    $farmer_phone = trim($_POST['farmer_phone']);
    $bag_quantity = intval($_POST['bag_quantity']);

    // ১ বস্তা = ০.০৫ টন (৫০ কেজি) ধরে ফাঁকা জায়গা হিসেব করা
    $requested_tons = $bag_quantity * 0.05;

    // স্টোরেজে পর্যাপ্ত ফাঁকা জায়গা আছে কিনা পরীক্ষা
    if ($requested_tons > $store_data['available_capacity']) {
        $message = "<p style='color: red;'>দুঃখিত! এই কোল্ড স্টোরেজে পর্যাপ্ত ফাঁকা জায়গা নেই। বর্তমান ফাঁকা জায়গা: " . $store_data['available_capacity'] . " টন।</p>";
    } else {
        // নির্দিষ্ট storage_id এবং user_email সহ বুকিং ইনসার্ট
        $insert_stmt = mysqli_prepare($conn, "INSERT INTO storage_bookings (storage_id, user_email, farmer_name, farmer_phone, bag_quantity, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        mysqli_stmt_bind_param($insert_stmt, "isssi", $storage_id, $user_email, $farmer_name, $farmer_phone, $bag_quantity);

        if (mysqli_stmt_execute($insert_stmt)) {
            $message = "<p style='color: green;'>আপনার বুকিং রিকোয়েস্ট কোল্ড স্টোরেজ মালিকের কাছে পাঠানো হয়েছে! ওনার অনুমোদন দিলে আপনার অ্যাকাউন্টে টোকেন দেখতে পাবেন।</p>";
        } else {
            $message = "<p style='color: red;'>ত্রুটি: " . mysqli_error($conn) . "</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>স্টোরেজ বুকিং - <?php echo htmlspecialchars($store_data['storage_name']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; }
        .form-box { max-width: 450px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h3 { text-align: center; color: #007bff; margin-bottom: 5px; }
        .capacity-info { text-align: center; color: #28a745; font-size: 14px; margin-bottom: 15px; font-weight: bold; }
        input[type="text"], input[type="number"] { width: 100%; padding: 10px; margin: 8px 0 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { background-color: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; }
        input[type="submit"]:hover { background-color: #218838; }
        .btn-back { display: inline-block; margin-top: 15px; color: #007bff; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-box">
    <h3><?php echo htmlspecialchars($store_data['storage_name']); ?></h3>
    <div class="capacity-info">ফাঁকা জায়গা আছে: <?php echo htmlspecialchars($store_data['available_capacity']); ?> টন</div>
    
    <?php echo $message; ?>

    <form method="POST" action="">
        <label>আপনার নাম:</label>
        <input type="text" name="farmer_name" required placeholder="আপনার নাম লিখুন">

        <label>মোবাইল নম্বর:</label>
        <input type="text" name="farmer_phone" required placeholder="০১৭XXXXXXXX">

        <label>বস্তার সংখ্যা (আলু/ফসল):</label>
        <input type="number" name="bag_quantity" min="1" required placeholder="যেমন: ১০০">

        <input type="submit" value="বুকিং সাবমিট করুন">
    </form>
    <a href="store_details.php" class="btn-back">← তালিকায় ফিরে যান</a>
</div>

</body>
</html>