<?php
$safeties = [
    [
        "title" => "ক্ষেতে কাজ করার সময় সুরক্ষা পোশাক ব্যবহার",
        "good_img" => "fimages/good_clothes.jpg",
        "good" => "হাতমোজা, জুতা ও লম্বা জামা পরে কাজ করা",
        "bad_imgs" => [
            "fimages/bad_clothes1.jpg",
            "fimages/bad_clothes2.jpg"
        ],
        "bad_text" => [
            "খালি পায়ে ক্ষেতে কাজ করা",
            "হাতমোজা ছাড়া কীটনাশক স্প্রে করা"
        ]
    ],
    [
        "title" => "কীটনাশক ব্যবহারে সতর্কতা",
        "good_img" => "fimages/good_spray.jpg",
        "good" => "মাস্ক পরে ও বাতাসের বিপরীতে না দাঁড়িয়ে স্প্রে করা",
        "bad_imgs" => [
            "fimages/bad_spray1.jpg",
            "fimages/bad_spray2.jpg"
        ],
        "bad_text" => [
            "মুখ ঢেকে না স্প্রে করা",
            "বাতাসের দিকে মুখ করে স্প্রে করা"
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>কৃষকের কাজের সময় সাবধানতা</title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:30px;}
.card{background:#fff;margin-bottom:25px;padding:20px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);}
.content{display:flex;gap:20px;flex-wrap:wrap;}
.section{flex:1;}
img{width:220px;height:160px;object-fit:cover;border-radius:8px;margin-bottom:8px;}
.good{color:green;font-weight:bold;}
.bad{color:red;font-weight:bold;}
.bad-imgs img{border:2px solid red;}
.good-img img{border:2px solid green;}
ul{margin-left:20px;}
@media(max-width:700px){
    img{width:100%;}
}
</style>
</head>
<body>

<h1> কৃষকের কাজের সময় প্রয়োজনীয় সাবধানতা</h1>

<?php $i=1; foreach($safeties as $s): ?>
<div class="card">
    <h2><?php echo $i++; ?>️⃣ <?php echo $s['title']; ?></h2>

    <div class="content">
        <!-- সঠিক পদ্ধতি -->
        <div class="section good-img">
            <h3 class="good"> সঠিক পদ্ধতি</h3>
            <img src="<?php echo $s['good_img']; ?>">
            <p><?php echo $s['good']; ?></p>
        </div>

        <!-- ভুল পদ্ধতি -->
        <div class="section bad-imgs">
            <h3 class="bad"> ভুল পদ্ধতি</h3>

            <?php foreach($s['bad_imgs'] as $img): ?>
                <img src="<?php echo $img; ?>">
            <?php endforeach; ?>

            <ul>
                <?php foreach($s['bad_text'] as $txt): ?>
                    <li><?php echo $txt; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</div>
<?php endforeach; ?>

</body>
</html>
