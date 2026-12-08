<?php
if (isset($_POST['send_sms'])) {
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    // Twilio থেকে ফ্রি অ্যাকাউন্ট খুললে এই ৩টি জিনিস পাবেন
    $sid    = "YOUR_TWILIO_ACCOUNT_SID"; // আপনার SID বসাবেন
    $token  = "YOUR_TWILIO_AUTH_TOKEN";   // আপনার টোকেন বসাবেন
    $twilio_number = "YOUR_TWILIO_PHONE_NUMBER"; // আপনার ফ্রি টুইলিও নাম্বার

    // টুইলিও এপিআই কল (কোনো জটিল লাইব্রেরি ছাড়াই সরাসরি কার্ল দিয়ে)
    $url = "https://api.twilio.com/2010-04-01/Accounts/$sid/Messages.json";
    $data = array(
        'From' => $twilio_number,
        'To' => $phone, // কৃষকের ফোন নাম্বার (যেমন: +88017XXXXXXXX)
        'Body' => "🌾 কৃষি অ্যালার্ট: " . $message
    );

    $post = http_build_query($data);
    $x = curl_init($url);
    curl_setopt($x, CURLOPT_POST, true);
    curl_setopt($x, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($x, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($x, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
    curl_setopt($x, CURLOPT_USERPWD, "$sid:$token");
    curl_setopt($x, CURLOPT_POSTFIELDS, $post);
    
    $y = curl_exec($x);
    curl_close($x);

    echo "<script>alert('কৃষকের ফোনে সফলভাবে জরুরি অ্যালার্ট এসএমএস পাঠানো হয়েছে!');</script>";
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>কৃষি এসএমএস অ্যালার্ট প্যানেল</title>
    <style>
        body { font-family: Arial; background: #f4f9f4; padding: 40px; }
        .box { max-width: 400px; margin: 0 auto; background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        input, textarea, button { width: 100%; padding: 10px; margin-top: 10px; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box; }
        button { background: #ff5722; color: white; font-weight: bold; cursor: pointer; border: none; }
    </style>
</head>
<body>

<div class="box">
    <h2>📢 জরুরি কৃষি এসএমএস</h2>
    <form action="" method="POST">
        <label>কৃষকের মোবাইল নাম্বার:</label>
        <input type="text" name="phone" placeholder="যেমন: +8801712345678" required>
        
        <label>অ্যালার্ট বার্তা (Message):</label>
        <textarea name="message" rows="4" placeholder="যেমন: আগামী ২৪ ঘণ্টায় ভারী বৃষ্টির সম্ভাবনা আছে। দ্রুত পাকা ধান কেটে ফেলুন।" required></textarea>
        
        <button type="submit" name="send_sms">এসএমএস পাঠান 🚀</button>
    </form>
</div>

</body>
</html>