<?php
include('db_connect.php');

$msg = "";

// টোকেন ও লট নম্বর সেট করে স্ট্যাটাস 'stored' করা
if (isset($_POST['assign_token'])) {
    $booking_id = intval($_POST['booking_id']);
    $token_number = mysqli_real_escape_string($conn, $_POST['token_number']);
    $lot_number = mysqli_real_escape_string($conn, $_POST['lot_number']);

    $update = "UPDATE storage_bookings 
               SET token_number = '$token_number', lot_number = '$lot_number', status = 'stored' 
               WHERE id = '$booking_id'";

    if (mysqli_query($conn, $update)) {
        $msg = "টোকেন ও লট নম্বর সফলভাবে বরাদ্দ করা হয়েছে!";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>অ্যাডমিন - বুকিং ম্যানেজমেন্ট</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #007bff; color: white; }
        .btn-submit { background-color: #28a745; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

<h2>কৃষকদের বুকিং রিকোয়েস্ট তালিকা</h2>
<?php if ($msg) echo "<p style='color:green;'><b>$msg</b></p>"; ?>

<table>
    <tr>
        <th>আইডি</th>
        <th>স্টোরেজ নাম</th>
        <th>কৃষকের নাম</th>
        <th>ফোন নম্বর</th>
        <th>বস্তা</th>
        <th>টোকেন নম্বর</th>
        <th>লট নম্বর</th>
        <th>স্ট্যাটাস</th>
        <th>অ্যাকশন</th>
    </tr>

    <?php
    $sql = "SELECT b.*, s.storage_name 
            FROM storage_bookings b 
            JOIN cold_storages s ON b.storage_id = s.id 
            ORDER BY b.id DESC";
    $res = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($res)) {
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['storage_name']); ?></td>
            <td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['farmer_phone']); ?></td>
            <td><?php echo htmlspecialchars($row['bag_quantity']); ?> বস্তা</td>
            
            <?php if ($row['status'] == 'pending'): ?>
                <form method="POST" action="">
                    <td><input type="text" name="token_number" placeholder="যেমন: TK-101" required style="width: 90px;"></td>
                    <td><input type="text" name="lot_number" placeholder="যেমন: LOT-A2" required style="width: 90px;"></td>
                    <td><span style="color:orange;">Pending</span></td>
                    <td>
                        <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                        <input type="submit" name="assign_token" value="অনুমোদন করুন" class="btn-submit">
                    </td>
                </form>
            <?php else: ?>
                <td><b><?php echo htmlspecialchars($row['token_number']); ?></b></td>
                <td><b><?php echo htmlspecialchars($row['lot_number']); ?></b></td>
                <td>
                    <?php 
                    if($row['status'] == 'stored') echo "<span style='color:green;'>মালামাল সংরক্ষিত (Stored)</span>";
                    if($row['status'] == 'released') echo "<span style='color:red;'>মালামাল খালাসকৃত (Released)</span>";
                    ?>
                </td>
                <td>সম্পন্ন</td>
            <?php endif; ?>
        </tr>
        <?php
    }
    ?>
</table>

</body>
</html>