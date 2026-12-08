<?php
session_start();
include('db_connect.php'); 

// স্টোর মালিক লগইন চেক
if (!isset($_SESSION['storage_id'])) {
    header("Location: store_owner_loginpage.php");
    exit();
}

$id = $_SESSION['storage_id'];

$message = "";

// ১. বুকিং এপ্রুভ বা রিজেক্ট করার লজিক
if (isset($_GET['action']) && isset($_GET['booking_id'])) {
    $booking_id = intval($_GET['booking_id']);
    $action = $_GET['action'];

    if ($action == 'approve') {
        // ৬ ডিজিটের টোকেন নম্বর তৈরি
        $token = "TOK-" . rand(100000, 999999);
        
        $update_stmt = mysqli_prepare($conn, "UPDATE storage_bookings SET status = 'approved', token_number = ? WHERE id = ? AND storage_id = ?");
        mysqli_stmt_bind_param($update_stmt, "sii", $token, $booking_id, $id);
        
        if (mysqli_stmt_execute($update_stmt)) {
            $message = "<p style='color: green; font-weight: bold;'>বুকিং অনুমোদন করা হয়েছে! টোকেন: $token</p>";
        }
    } elseif ($action == 'reject') {
        $update_stmt = mysqli_prepare($conn, "UPDATE storage_bookings SET status = 'rejected' WHERE id = ? AND storage_id = ?");
        mysqli_stmt_bind_param($update_stmt, "ii", $booking_id, $id);
        
        if (mysqli_stmt_execute($update_stmt)) {
            $message = "<p style='color: red; font-weight: bold;'>বুকিং বাতিল করা হয়েছে।</p>";
        }
    }
}

// ২. বর্তমান স্টোরেজের তথ্য তুলে আনা
$query = "SELECT * FROM cold_storages WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// ৩. এই নির্দিষ্ট স্টোরেজের সব বুকিং রিকোয়েস্ট তুলে আনা
$booking_query = "SELECT * FROM storage_bookings WHERE storage_id = '$id' ORDER BY id DESC";
$booking_result = mysqli_query($conn, $booking_query);
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>স্টোর মালিক ড্যাশবোর্ড - <?php echo htmlspecialchars($data['storage_name']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; }
        .container { display: flex; gap: 20px; flex-wrap: wrap; }
        .card { border: 1px solid #ccc; padding: 20px; border-radius: 8px; background: #fff; width: 350px; }
        .booking-table-box { border: 1px solid #ccc; padding: 20px; border-radius: 8px; background: #fff; flex: 1; min-width: 500px; }
        .form-group { margin-bottom: 15px; }
        input[type="number"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: center; }
        th { background-color: #007bff; color: white; }
        .btn-approve { background-color: #28a745; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; }
        .btn-reject { background-color: #dc3545; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 13px; }
        .status-pending { color: orange; font-weight: bold; }
        .status-approved { color: green; font-weight: bold; }
        .status-rejected { color: red; font-weight: bold; }
    </style>
</head>
<body>

    <h2>স্বাগতম, <?php echo htmlspecialchars($data['storage_name']); ?></h2>
    <a href="logout.php">লগআউট</a>
    <hr>

    <?php echo $message; ?>

    <div class="container">
        <!-- ১. স্টোরেজের নিজস্ব বিবরণ ও স্পেস আপডেট -->
        <div class="card">
            <h3>আপনার স্টোরেজের বিবরণ</h3>
            <p><strong>ইমেইল:</strong> <?php echo htmlspecialchars($data['email']); ?></p>
            <p><strong>হেল্পলাইন:</strong> <?php echo htmlspecialchars($data['helpline']); ?></p>
            <p><strong>লাইসেন্স নং:</strong> <?php echo htmlspecialchars($data['license_no']); ?></p>
            <p><strong>মোট ক্যাপাসিটি:</strong> <?php echo htmlspecialchars($data['capacity']); ?> টন</p>
            <p><strong>ঠিকানা:</strong> <?php echo htmlspecialchars($data['village'] . ', ' . $data['district'] . ', ' . $data['division']); ?></p>

            <hr>

            <h3>ফাঁকা স্পেস আপডেট করুন</h3>
            
            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <p style="color: green;">ফাঁকা স্পেস সফলভাবে আপডেট হয়েছে!</p>
            <?php endif; ?>

            <form action="update_capacity.php" method="POST">
                <div class="form-group">
                    <label>বর্তমানে কত টন স্পেস ফাঁকা আছে?</label><br>
                    <input type="number" name="available_capacity" value="<?php echo isset($data['available_capacity']) ? $data['available_capacity'] : 0; ?>" required>
                </div>
                <button type="submit" name="update_btn">স্পেস আপডেট করুন</button>
            </form>
        </div>

        <!-- ২. নতুন বুকিং রিকোয়েস্ট তালিকা -->
        <div class="booking-table-box">
            <h3>কৃষকদের বুকিং রিকোয়েস্ট তালিকা</h3>
            <table>
                <thead>
                    <tr>
                        <th>কৃষকের নাম</th>
                        <th>ফোন নম্বর</th>
                        <th>বস্তা</th>
                        <th>স্ট্যাটাস / টোকেন</th>
                        <th>অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($booking_result) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($booking_result)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['farmer_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['farmer_phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['bag_quantity']); ?> টি</td>
                                <td>
                                    <?php 
                                    if ($row['status'] == 'pending') {
                                        echo "<span class='status-pending'>অপেক্ষমাণ</span>";
                                    } elseif ($row['status'] == 'approved') {
                                        echo "<span class='status-approved'>অনুমোদিত<br>(" . (isset($row['token_number']) ? $row['token_number'] : 'N/A') . ")</span>";
                                    } else {
                                        echo "<span class='status-rejected'>বাতিল</span>";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'pending') { ?>
                                        <a href="?action=approve&booking_id=<?php echo $row['id']; ?>" class="btn-approve" onclick="return confirm('অনুমোদন করতে চান?');">অনুমোদন</a>
                                        <a href="?action=reject&booking_id=<?php echo $row['id']; ?>" class="btn-reject" onclick="return confirm('বাতিল করতে চান?');">বাতিল</a>
                                    <?php } else { echo "সম্পন্ন"; } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5">এখনো কোনো বুকিং রিকোয়েস্ট আসেনি।</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>