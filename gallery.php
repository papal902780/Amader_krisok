<?php
$works = [
    ["চাষ প্রস্তুতি","জমি চাষের আগে ভালোভাবে মাটি প্রস্তুত করা জরুরি","fimages/agri1.jpg"],
    ["বীজ নির্বাচন","উন্নত ও মানসম্মত বীজ নির্বাচন করলে ফলন বাড়ে","fimages/agri2.jpg"],
    ["বপন","সঠিক সময়ে বীজ বপন করলে ফসল ভালো হয়","fimages/agri3.jpg"],
    ["চারা রোপণ","সঠিক দূরত্বে চারা রোপণ করতে হবে","fimages/agri4.jpg"],
    ["সেচ","পরিমিত সেচ ফসলের বৃদ্ধি নিশ্চিত করে","fimages/agri5.jpg"],
    ["আগাছা দমন","আগাছা পরিষ্কার রাখলে পুষ্টি নষ্ট হয় না","fimages/agri6.jpg"],
    ["সার প্রয়োগ","সঠিক মাত্রায় সার প্রয়োগ করা দরকার","fimages/agri7.jpg"],
    ["কীটনাশক ব্যবহার","নিরাপদভাবে কীটনাশক প্রয়োগ করতে হবে","fimages/agri8.jpg"],
    ["ফসল পরিচর্যা","নিয়মিত ফসল পর্যবেক্ষণ জরুরি","fimages/agri9.jpg"],
    ["ফসল পাকা","ফসল পাকার সময় বিশেষ নজর দরকার","fimages/agri10.jpg"],
    ["ফসল কাটা","সময়মতো ফসল কাটা উচিত","fimages/agri11.jpg"],
    ["সংরক্ষণ","ফসল সঠিকভাবে সংরক্ষণ করলে ক্ষতি কমে","fimages/agri12.jpg"]
];
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>কৃষি কাজের ধাপসমূহ</title>

<style>
body{
    font-family: Arial;
    background:#f2f4f7;
    padding:0px;
}
h1{
    text-align:center;
    margin-bottom:30px;
}
.gallery{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
    gap:30px;
}
.card{
    background:#fff;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 6px 14px rgba(0,0,0,0.1);
}

.card img{
    width:110%;
    height:170px;
    object-fit:cover;
    transition: transform 0.3s ease; /* smooth zoom */
}

/* Hover effect */
.card img:hover{
    transform: scale(1.1); /* 10% zoom */
}



.card .content{
    padding:15px;
}
.card h3{
    margin:0 0 8px;
    color:#2c3e50;
}
.card p{
    font-size:14px;
    color:#555;
}
.serial{
    font-weight:bold;
    color:green;
}
</style>
</head>

<body>

<h1> কৃষি কাজের ধাপসমূহ</h1>

<div class="gallery">
<?php $i=1; foreach($works as $w): ?>
    <div class="card">
        <img src="<?= $w[2]; ?>">
        <div class="content">
            <h3><span class="serial"><?= $i++; ?>.</span> <?= $w[0]; ?></h3>
            <p><?= $w[1]; ?></p>
        </div>
    </div>
<?php endforeach; ?>
</div>



</body>
</html>
