<?php
echo "
<h2>ফসলের ধরন ও সময় অনুযায়ী কৃষি পরামর্শ</h2>

<p>
বাংলাদেশ একটি কৃষিনির্ভর দেশ। এখানকার আবহাওয়া, মাটি ও ঋতুভিত্তিক পরিবেশ বিভিন্ন ধরনের ফসল উৎপাদনের জন্য অত্যন্ত উপযোগী।
তবে সঠিক ফসল নির্বাচন এবং সময়মতো চাষ না করলে কাঙ্ক্ষিত ফলন পাওয়া যায় না।
তাই ফসলের ধরন ও মৌসুম অনুযায়ী পরিকল্পিতভাবে চাষ করা অত্যন্ত গুরুত্বপূর্ণ।
</p>

<p>
বাংলাদেশে প্রধানত তিনটি কৃষি মৌসুম রয়েছে—খরিফ-১, খরিফ-২ ও রবি মৌসুম।
প্রতিটি মৌসুমে নির্দিষ্ট কিছু ফসল ভালো ফলন দেয়।
</p>

<p>
খরিফ-১ মৌসুম সাধারণত মার্চ থেকে জুন পর্যন্ত বিস্তৃত।
এই সময় আউশ ধান, ভুট্টা, পাট, তিল, মুগ ডাল ও বিভিন্ন শাকসবজি চাষ করা যায়।
জমিতে পানি নিষ্কাশনের ব্যবস্থা রাখা জরুরি।
</p>

<p>
খরিফ-২ মৌসুম জুলাই থেকে অক্টোবর-নভেম্বর পর্যন্ত স্থায়ী হয়।
এই মৌসুমে আমন ধান প্রধান ফসল।
উন্নত জাতের চারা নির্বাচন ও নিয়মিত আগাছা দমন প্রয়োজন।
</p>

<p>
রবি মৌসুম নভেম্বর থেকে মার্চ পর্যন্ত চলে।
এই সময় বোরো ধান, গম, আলু, সরিষা, ডাল, শীতকালীন সবজি চাষ করা হয়।
সঠিক সেচ ব্যবস্থাপনা এই মৌসুমে অত্যন্ত গুরুত্বপূর্ণ।
</p>

<p>
ফসল নির্বাচন করার সময় মাটির ধরন বিবেচনা করা জরুরি।
দোঁআশ মাটিতে অধিকাংশ ফসল ভালো হয়।
জৈব সার ব্যবহারে মাটির উর্বরতা বাড়ে।
</p>

<p>
রোগ ও পোকা দমনে প্রথমে জৈব পদ্ধতি ব্যবহার করা উচিত।
প্রয়োজনে কৃষি কর্মকর্তার পরামর্শ অনুযায়ী কীটনাশক ব্যবহার করতে হবে।
</p>

<p>
সঠিক পরিকল্পনা, উন্নত প্রযুক্তি ও নিয়মিত পরিচর্যার মাধ্যমে কৃষক ভালো ফলন ও লাভ অর্জন করতে পারেন।
</p>

";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bangladesh Farmer Training</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f9f4;
        }
        
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            padding: 30px;
        }
        .block {
            background: white;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.4s, box-shadow 0.4s;
            animation: fadeUp 1.2s ease;
        }
        .block:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .block img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }
        .block-content {
            padding: 15px;
        }
        .block-content h3 {
            margin: 0 0 10px;
            color: #2e7d32;
        }
        .block-content p {
            margin: 0;
            color: #555;
            line-height: 1.5;
        }
        footer {
            text-align: center;
            padding: 15px;
            background: #2e7d32;
            color: white;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>কৃষকদের উন্নত প্রশিক্ষণের মাধ্যমে আধুনিক কৃষি গড়ে তোলা</h1>
</div>

<div class="container">

    <!-- Block 1 -->
    <div class="block">
        <div class="block-content">
            <h3>১. আধুনিক ধান চাষ প্রশিক্ষণ</h3>
            <p>উচ্চ ফলনশীল ধান চাষ, জমি প্রস্তুতি, রোপণ ও আধুনিক পরিচর্যা পদ্ধতি শেখানো হয়।</p>
        </div>
    </div>

    <!-- Block 2 -->
    <div class="block">
        <div class="block-content">
            <h3>২. সবজি চাষ প্রযুক্তি</h3>
            <p>মৌসুমভিত্তিক সবজি চাষ, বীজ নির্বাচন ও রোগবালাই দমন বিষয়ে প্রশিক্ষণ।</p>
        </div>
    </div>

    <!-- Block 3 -->
    <div class="block">
        <div class="block-content">
            <h3>৩. ফল বাগান ব্যবস্থাপনা</h3>
            <p>আম, লিচু, পেয়ারা সহ বিভিন্ন ফলের আধুনিক বাগান ব্যবস্থাপনা কৌশল।</p>
        </div>
    </div>

    <!-- Block 4 -->
    <div class="block">
        <div class="block-content">
            <h3>৪. জৈব সার ব্যবহার</h3>
            <p>কম্পোস্ট, ভার্মি সার ও সবুজ সার ব্যবহারের সঠিক নিয়ম শেখানো হয়।</p>
        </div>
    </div>

    <!-- Block 5 -->
    <div class="block">
        <div class="block-content">
            <h3>৫. কীট ও রোগ ব্যবস্থাপনা</h3>
            <p>ফসলের ক্ষতিকর পোকা ও রোগ শনাক্তকরণ এবং নিরাপদ দমন পদ্ধতি।</p>
        </div>
    </div>

    <!-- Block 6 -->
    <div class="block">
        <div class="block-content">
            <h3>৬. আধুনিক সেচ ব্যবস্থা</h3>
            <p>ড্রিপ ও স্প্রিংকলার সেচ পদ্ধতির ব্যবহার ও পানির সাশ্রয় কৌশল।</p>
        </div>
    </div>

    <!-- Block 7 -->
    <div class="block">
        <div class="block-content">
            <h3>৭. মাটির স্বাস্থ্য উন্নয়ন</h3>
            <p>মাটির পরীক্ষা, পুষ্টি উপাদান ব্যবস্থাপনা ও উর্বরতা বৃদ্ধি।</p>
        </div>
    </div>

    <!-- Block 8 -->
    <div class="block">
        <div class="block-content">
            <h3>৮. কৃষি যন্ত্রপাতি ব্যবহার</h3>
            <p>আধুনিক কৃষি যন্ত্রের ব্যবহার ও রক্ষণাবেক্ষণ বিষয়ে প্রশিক্ষণ।</p>
        </div>
    </div>

    <!-- Block 9 -->
    <div class="block">
        <div class="block-content">
            <h3>৯. বীজ সংরক্ষণ কৌশল</h3>
            <p>উন্নত মানের বীজ সংরক্ষণ ও পুনরায় ব্যবহারের সঠিক নিয়ম।</p>
        </div>
    </div>

    <!-- Block 10 -->
    <div class="block">
        <div class="block-content">
            <h3>১০. জলবায়ু সহনশীল কৃষি</h3>
            <p>জলবায়ু পরিবর্তন মোকাবিলায় সহনশীল ফসল চাষের কৌশল।</p>
        </div>
    </div>

    <!-- Block 11 -->
    <div class="block">
        <div class="block-content">
            <h3>১১. ফসল সংগ্রহ ও সংরক্ষণ</h3>
            <p>ফসল কাটার সঠিক সময়, সংরক্ষণ ও বাজারজাতকরণ পদ্ধতি।</p>
        </div>
    </div>

    <!-- Block 12 -->
    <div class="block">
        <div class="block-content">
            <h3>১২. কৃষি উদ্যোক্তা উন্নয়ন</h3>
            <p>কৃষিভিত্তিক উদ্যোক্তা গড়ে তোলার জন্য পরিকল্পনা ও প্রশিক্ষণ।</p>
        </div>
    </div>

</div>

<footer>
 <?php echo date('Y'); ?> Bangladesh Farmer Training
</footer>



</body>
</html>

