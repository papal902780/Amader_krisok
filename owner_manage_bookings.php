<?php
session_start();
include('db_connect.php');


if (!isset($_SESSION['owner_storage_id'])) {
    
    $owner_storage_id = 1; 
} else {
    $owner_storage_id = $_SESSION['owner_storage_id'];
}

$msg = "";

if (isset($_POST['assign_token'])) {
    $booking_id = intval($_POST['booking_id']);
    $token_number = mysqli_real_escape_string($conn, $_POST['token_number']);
    $lot_number = mysqli_real_escape_string($conn, $_POST['lot_number']);

    $update = "UPDATE storage_bookings 
               SET token_number = '$token_number', lot_number = '$lot_number', status = 'stored' 
               WHERE id = '$booking_id' AND storage_id = '$owner_storage_id'";

    if (mysqli_query($conn, $update)) {
        $msg = "টোকেন ও লট নম্বর সফলভাবে কৃষককে বরাদ্দ করা হয়েছে!";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>স্টোরেজ ওনার ড্যাশবোর্ড - বুকিং ম্যানেজমেন্ট</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #28a745; color: white; }
        .btn-submit { background-color: #007bff; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<h2>আমার স্টোরেজের বুকিং রিকোয়েস্ট সমূহ</h2>
<?php if ($msg) echo "<p style='color:green;'><b>$msg</b></p>"; ?>

<table>
    <tr>
        <th>বুকিং আইডি</th>
        <th>কৃষকের নাম</th>
        <th>ফোন নম্বর</th>
        <th>বস্তার পরিমাণ</th>
        <th>টোকেন নম্বর</th>
        <th>লট নম্বর</th>
        <th>স্ট্যাটাস</th>
        <th>অ্যাকশন</th>
    </tr>

    <?php

    $sql = "SELECT * FROM storage_bookings 
            WHERE storage_id = '$owner_storage_id' 
            ORDER BY id DESC";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            ?>
            <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
                <td><?php echo htmlspecialchars($row['farmer_phone']); ?></td>
                <td><?php echo htmlspecialchars($row['bag_quantity']); ?> বস্তা</td>
                
                <?php if ($row['status'] == 'pending'): ?>
                    <form method="POST" action="">
                        <td><input type="text" name="token_number" placeholder="যেমন: TK-501" required style="width: 100px;"></td>
                        <td><input type="text" name="lot_number" placeholder="যেমন: LOT-A1" required style="width: 100px;"></td>
                        <td><span style="color:orange; font-weight:bold;">অপেক্ষমাণ</span></td>
                        <td>
                            <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                            <input type="submit" name="assign_token" value="অনুমোদন দিন" class="btn-submit">
                        </td>
                    </form>
                <?php else: ?>
                    <td><b><?php echo htmlspecialchars($row['token_number']); ?></b></td>
                    <td><b><?php echo htmlspecialchars($row['lot_number']); ?></b></td>
                    <td>
                        <?php 
                        if($row['status'] == 'stored') echo "<span style='color:green; font-weight:bold;'>জমা আছে</span>";
                        if($row['status'] == 'released') echo "<span style='color:red; font-weight:bold;'>খালাসকৃত</span>";
                        ?>
                    </td>
                    <td>সম্পন্ন</td>
                <?php endif; ?>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='8'>এখনো কোনো বুকিং রিকোয়েস্ট আসেনি।</td></tr>";
    }
    ?>
</table>

</body>
</html>