<?php
include('db_connect.php');

$search_result = null;
$error_msg = "";
$success_msg = "";

// টোকেন নম্বর সার্চ
if (isset($_GET['search_token'])) {
    $token = mysqli_real_escape_string($conn, trim($_GET['search_token']));
    
    $query = "SELECT b.*, s.storage_name, s.village, s.district 
              FROM storage_bookings b 
              JOIN cold_storages s ON b.storage_id = s.id 
              WHERE b.token_number = '$token'";
              
    $res = mysqli_query($conn, $query);
    if (mysqli_num_rows($res) > 0) {
        $search_result = mysqli_fetch_assoc($res);
    } else {
        $error_msg = "উক্ত টোকেন নম্বরে কোনো মালামাল খুঁজে পাওয়া যায়নি!";
    }
}

// মালামাল ডেলিভারি/খালাস নিশ্চিত করা
if (isset($_POST['release_goods'])) {
    $booking_id = intval($_POST['booking_id']);
    
    $update = "UPDATE storage_bookings SET status = 'released' WHERE id = '$booking_id'";
    if (mysqli_query($conn, $update)) {
        $success_msg = "মালামাল সফলভাবে খালাস (Release) করা হয়েছে!";
        $search_result = null;
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>টোকেন সার্চ ও ডেলিভারি</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; }
        .box { max-width: 500px; margin: 30px auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .search-form { display: flex; gap: 10px; margin-bottom: 20px; }
        .search-form input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .search-form input[type="submit"] { padding: 10px 15px; background: #17a2b8; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .card-details { border-top: 2px solid #007bff; padding-top: 15px; }
        .btn-release { width: 100%; background-color: #dc3545; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 15px; }
    </style>
</head>
<body>

<div class="box">
    <h3 style="text-align: center; color: #333;">টোকেন দিয়ে মালামালের তথ্য বের করুন</h3>

    <form class="search-form" method="GET" action="">
        <input type="text" name="search_token" placeholder="যেমন: TK-101" value="<?php echo isset($_GET['search_token']) ? htmlspecialchars($_GET['search_token']) : ''; ?>" required>
        <input type="submit" value="সার্চ করুন">
    </form>

    <?php 
    if ($error_msg) echo "<p style='color:red;'>$error_msg</p>"; 
    if ($success_msg) echo "<p style='color:green;'><b>$success_msg</b></p>"; 
    ?>

    <?php if ($search_result): ?>
        <div class="card-details">
            <h4>কোল্ড স্টোরেজ: <?php echo htmlspecialchars($search_result['storage_name']); ?></h4>
            <p><strong>কৃষকের নাম:</strong> <?php echo htmlspecialchars($search_result['farmer_name']); ?></p>
            <p><strong>মোবাইল নম্বর:</strong> <?php echo htmlspecialchars($search_result['farmer_phone']); ?></p>
            <p><strong>লট নম্বর (Lot No):</strong> <span style="background: #ffecb3; padding: 3px 8px; border-radius: 3px; font-weight: bold;"><?php echo htmlspecialchars($search_result['lot_number']); ?></span></p>
            <p><strong>জমাকৃত বস্তা:</strong> <?php echo htmlspecialchars($search_result['bag_quantity']); ?> বস্তা</p>
            <p><strong>বর্তমান অবস্থা:</strong> 
                <?php 
                if ($search_result['status'] == 'stored') {
                    echo "<span style='color: green; font-weight: bold;'>সংরক্ষিত আছে</span>";
                } elseif ($search_result['status'] == 'released') {
                    echo "<span style='color: red; font-weight: bold;'>ইতোমধ্যে বের করে নেওয়া হয়েছে</span>";
                }
                ?>
            </p>

            <?php if ($search_result['status'] == 'stored'): ?>
                <form method="POST" action="" onsubmit="return confirm('আপনি কি নিশ্চিত যে মালামাল উঠিয়ে নিতে চান?');">
                    <input type="hidden" name="booking_id" value="<?php echo $search_result['id']; ?>">
                    <input type="submit" name="release_goods" value="মালামাল বের করুন (Confirm Release)" class="btn-release">
                </form>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <p style="text-align: center; margin-top: 20px;"><a href="store_details.php">← স্টোরেজ তালিকায় ফিরে যান</a></p>
</div>

</body>
</html>