<?php
include('db_connect.php');
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সকল কোল্ড স্টোরেজের তালিকা - আমাদের কৃষক</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .top-bar {
            text-align: center;
            margin-bottom: 25px;
        }
        .btn-track {
            background-color: #17a2b8;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .store-card {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .store-card:hover {
            transform: translateY(-5px);
        }
        .store-card h3 {
            margin-top: 0;
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }
        .info-item {
            margin: 8px 0;
            font-size: 14px;
            color: #555;
        }
        .badge-available {
            background-color: #28a745;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .badge-full {
            background-color: #dc3545;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: bold;
        }
        .btn-book {
            display: block;
            background-color: #28a745;
            color: white;
            text-align: center;
            padding: 8px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <h2>রেজিস্টার্ড কোল্ড স্টোরেজ সমূহ</h2>
    
    <div class="top-bar">
        <a href="release_crop.php" class="btn-track">🔍 টোকেন দিয়ে মালামাল বের/চেক করুন</a>
    </div>

    <div class="container">
        <?php
        $query = "SELECT * FROM cold_storages WHERE status = 'approved' ORDER BY id DESC";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="store-card">
                    <div>
                        <h3><?php echo htmlspecialchars($row['storage_name']); ?></h3>
                        
                        <div class="info-item">
                            <strong>ঠিকানা:</strong> <?php echo htmlspecialchars($row['village']) . ', ' . htmlspecialchars($row['district']) . ', ' . htmlspecialchars($row['division']); ?>
                        </div>
                        
                        <div class="info-item">
                            <strong>হেল্পলাইন:</strong> <?php echo htmlspecialchars($row['helpline']); ?>
                        </div>
                        
                        <div class="info-item">
                            <strong>মোট ক্যাপাসিটি:</strong> <?php echo htmlspecialchars($row['capacity']); ?> টন
                        </div>
                        
                        <div class="info-item">
                            <strong>ফাঁকা জায়গা:</strong> 
                            <?php if ($row['available_capacity'] > 0): ?>
                                <span class="badge-available"><?php echo htmlspecialchars($row['available_capacity']); ?> টন ফাঁকা</span>
                            <?php else: ?>
                                <span class="badge-full">ফাঁকা নেই</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <?php if ($row['available_capacity'] > 0): ?>
                            <a href="book_storage.php?storage_id=<?php echo $row['id']; ?>" class="btn-book">বুকিং দিন</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p style='text-align: center; width: 100%;'>বর্তমানে কোনো অনুমোদিত কোল্ড স্টোরেজ যুক্ত করা হয়নি।</p>";
        }
        ?>
    </div>

</body>
</html>