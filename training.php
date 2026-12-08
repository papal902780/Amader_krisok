<?php

?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>কৃষি প্রশিক্ষণ</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f6f7f9;
}

h1{
    text-align:center;
    padding:25px 10px;
    margin:0;
    font-size:32px;
}

.slider-wrapper{
    width:100%;
    overflow:hidden;
    padding:30px 0;
}

.slider-track{
    display:flex;
    gap:25px;
    animation: autoSlide 20s linear infinite;
}

.cardd{
    min-width:300px;
    height:420px;
    border-radius:20px;
    position:relative;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.cardd img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.overlay{
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    padding:20px;
    background:linear-gradient(to top, rgba(0,0,0,0.75), rgba(0,0,0,0));
    color:#fff;
}

.overlay p{
    font-size:14px;
    line-height:1.4;
    margin-bottom:10px;
}

.overlay h3{
    margin:0;
    font-size:18px;
}

.overlay span{
    font-size:13px;
    opacity:0.9;
}


@keyframes autoSlide{
    0%{
        transform:translateX(0);
    }
    100%{
        transform:translateX(-200%);
    }
}

.slider-wrapper:hover .slider-track{
    animation-play-state: paused;
}
</style>
</head>

<body>

<h1>কৃষি প্রশিক্ষণ</h1>

<div class="slider-wrapper">
<div class="slider-track">

    <div class="cardd">
        <img src="fimages/photo1.jpg">
        <div class="overlay">
            <p>দুই বছর আগেও এমন ফলনের স্বপ্ন দেখিনি। প্রশিক্ষণ আমাকে বদলে দিয়েছে।</p>
            <h3>মো. শহিদুল ইসলাম</h3>
            <span>সবজি চাষি, রাজশাহী</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo2.jpg">
        <div class="overlay">
            <p>ভুট্টা চাষে আধুনিক প্রশিক্ষণ পেয়ে এখন আমি লাভবান।</p>
            <h3>চায়না বেগম</h3>
            <span>ভুট্টা চাষি, খামারজপুর</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo3.jpg">
        <div class="overlay">
            <p>এই প্রশিক্ষণ আমাকে কৃষি উদ্যোক্তা হিসেবে দাঁড়াতে সাহায্য করেছে।</p>
            <h3>বায়েজিদ বোস্তামী</h3>
            <span>কৃষি উপকরণ বিক্রেতা</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo4.jpg">
        <div class="overlay">
            <p>মাটি পরীক্ষা ও সঠিক সার ব্যবহারে ফলন বেড়েছে।</p>
            <h3>রফিকুল ইসলাম</h3>
            <span>ধান চাষি</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo5.jpg">
        <div class="overlay">
            <p>প্রশিক্ষণের মাধ্যমে আধুনিক লাউ চাষ পদ্ধতি শিখেছি।</p>
            <h3>ললিতা বেগম</h3>
            <span>লাউ চাষি</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo6.jpg">
        <div class="overlay">
            <p>দুই বছর আগেও এমন ফলনের স্বপ্ন দেখিনি। প্রশিক্ষণ আমাকে বদলে দিয়েছে।</p>
            <h3>মো. শহিদুল ইসলাম</h3>
            <span>তরমুজ চাষি, রংপুর</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo7.jpg">
        <div class="overlay">
            <p>সিম চাষে আধুনিক প্রশিক্ষণ পেয়ে এখন আমি লাভবান।</p>
            <h3>মমেনা বেগম</h3>
            <span>সিম চাষি, খামারজপুর</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo8.jpg">
        <div class="overlay">
            <p>এই প্রশিক্ষণ আমাকে ফুল উতপাদন উদ্যোক্তা হিসেবে দাঁড়াতে সাহায্য করেছে।</p>
            <h3>শরিফা বেগম</h3>
            <span>ফুল চাষি, কুমিল্লা</span>
        </div>
    </div>
     <div class="cardd">
        <img src="fimages/photo9.jpg">
        <div class="overlay">
            <p>পেপে চাষে আধুনিক প্রশিক্ষণ পেয়ে এখন আমি লাভবান।</p>
            <h3>আদিত্য সেন</h3>
            <span>পেপে চাষি, রংপুর</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo10.jpg">
        <div class="overlay">
            <p>এই প্রশিক্ষণ আমাকে কৃষিতে সাহায্য করেছে।</p>
            <h3>ফাতেমা বেগম</h3>
            <span>শষা চাষি,জামালপুর</span>
        </div>
    </div> 
    <div class="cardd">
        <img src="fimages/photo11.jpg">
        <div class="overlay">
            <p>আলু চাষে আধুনিক প্রশিক্ষণ পেয়ে এখন আমি লাভবান।</p>
            <h3>শিমুল ঘোশ</h3>
            <span>আলু চাষি, কুমিল্লা</span>
        </div>
    </div>

    <div class="cardd">
        <img src="fimages/photo12.jpg">
        <div class="overlay">
            <p>এই প্রশিক্ষণ আমাকে আত্নানির্ভশীল হতে সাহায্য করেছে।</p>
            <h3>মরিয়ম বেগম</h3>
            <span>পটল চাষি,দিনাজপুর</span>
        </div>
    </div>

</div>
</div>

</body>
</html>
