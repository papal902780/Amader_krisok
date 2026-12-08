<?php
session_start();
include('db_connect.php');

// ইউজার লগইন চেক
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['email'];

// ইউজারের নিজস্ব সব বুকিং রিকোয়েস্ট তুলে আনা
$query = "SELECT sb.*, cs.storage_name, cs.helpline, cs.district 
          FROM storage_bookings sb 
          JOIN cold_storages cs ON sb.storage_id = cs.id 
          WHERE sb.user_email = ? 
          ORDER BY sb.id DESC";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $user_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>আমার বুকিং ও টোকেন</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 20px; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #007bff; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: center; }
        th { background-color: #28a745; color: white; }
        .token-box { background-color: #e8f5e9; border: 1px dashed #28a745; color: #2e7d32; font-weight: bold; padding: 5px 8px; border-radius: 4px; display: inline-block; font-size: 15px; }
        .status-pending { color: #d97706; font-weight: bold; }
        .status-rejected { color: #dc2626; font-weight: bold; }
        .btn-home { display: inline-block; margin-bottom: 15px; text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="btn-home">← হোম পেজে ফিরে যান</a>
    <h2>আমার স্টোরেজ বুকিং ও টোকেন তালিকা</h2>

    <table>
        <thead>
            <tr>
                <th>কোল্ড স্টোরেজের নাম</th>
                <th>জেলা</th>
                <th>বস্তা সংখ্যা</th>
                <th>স্ট্যাটাস</th>
                <th>টোকেন নম্বর</th>
                <th>যোগাযোগ</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($row['storage_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['district']); ?></td>
                        <td><?php echo htmlspecialchars($row['bag_quantity']); ?> টি</td>
                        <td>
                            <?php 
                            if ($row['status'] == 'pending') {
                                echo "<span class='status-pending'>অপেক্ষমাণ</span>";
                            } elseif ($row['status'] == 'approved') {
                                echo "<span style='color: green; font-weight: bold;'>অনুমোদিত</span>";
                            } else {
                                echo "<span class='status-rejected'>বাতিল</span>";
                            }
                            ?>
                        </td>
                        <td>
                            <?php 
                            if ($row['status'] == 'approved' && !empty($row['token_number'])) {
                                echo "<div class='token-box'>" . htmlspecialchars($row['token_number']) . "</div>";
                            } elseif ($row['status'] == 'pending') {
                                echo "<em>অনুমোদনের পর পাবেন</em>";
                            } else {
                                echo "—";
                            }
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['helpline']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="6">আপনি এখনো কোনো কোল্ড স্টোরেজে বুকিং করেননি।</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>