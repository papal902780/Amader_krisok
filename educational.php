<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>কৃষি প্রযুক্তি সেবা</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#fff7e0;
}

.container{
    max-width:1200px;
    margin:60px auto;
    padding:20px;
}

h1{
    text-align:center;
    color:#1e8e3e;
    font-size:36px;
}

.subtitle{
    text-align:center;
    color:#555;
    margin-bottom:50px;
}

/* Grid */
.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
    gap:30px;
}


.card{
    position:relative;
    background:#ffffff;
    padding:30px;
    border-radius:20px;
    overflow:hidden;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

/* Hover animation */
.card:hover{
    transform: translateY(-12px) scale(1.03);
    box-shadow: 0 18px 35px rgba(30,142,62,0.25);
}

.card:hover::before{
    animation-duration:1.5s;
}


/* Animated Border */
.card::before{
    content:"";
    position:absolute;
    inset:0;
    border-radius:20px;
    padding:3px;
    background:linear-gradient(
        90deg,
        #1e8e3e,
        #7cb342,
        #1e8e3e
    );
    -webkit-mask:
        linear-gradient(#fff 0 0) content-box,
        linear-gradient(#fff 0 0);
    -webkit-mask-composite:xor;
    mask-composite:exclude;
    animation:borderMove 3s linear infinite;
}

@keyframes borderMove{
    0%{ background-position:0% 50%; }
    100%{ background-position:100% 50%; }
}

.card h3{
    color:#1e8e3e;
    margin-bottom:15px;
}

.card ul{
    padding-left:18px;
}

.card ul li{
    margin-bottom:8px;
    color:#444;
}
</style>
</head>

<body>

<div class="container">
    <h1>আমাদের কৃষি প্রযুক্তি সেবা</h1>
    <p class="subtitle">
        আধুনিক প্রযুক্তির মাধ্যমে কৃষকদের উৎপাদন বৃদ্ধি ও নিরাপদ কৃষি নিশ্চিতকরণ
    </p>

    <div class="grid">

        <!-- Block 1 -->
        <div class="card">
            <h3>স্মার্ট কৃষি পরামর্শ</h3>
            <ul>
                <li>মাটি ও ফসল বিশ্লেষণ</li>
                <li>ফসল রোগ নির্ণয়</li>
                <li>সঠিক সার ব্যবস্থাপনা</li>
                <li>আবহাওয়া ভিত্তিক পরামর্শ</li>
                <li>উৎপাদন বৃদ্ধি কৌশল</li>
            </ul>
        </div>

        <!-- Block 2 -->
        <div class="card">
            <h3>কৃষি উপকরণ ও বাজার</h3>
            <ul>
                <li>মানসম্মত বীজ ও সার</li>
                <li>ন্যায্যমূল্যে কৃষি উপকরণ</li>
                <li>ডিজিটাল কৃষি বাজার</li>
                <li>ক্রেতা-বিক্রেতা সংযোগ</li>
                <li>লজিস্টিক সহায়তা</li>
            </ul>
        </div>

        <!-- Block 3 -->
        <div class="card">
            <h3>ঝুঁকি ও আর্থিক সুরক্ষা</h3>
            <ul>
                <li>ফসল বীমা সুবিধা</li>
                <li>প্রাকৃতিক দুর্যোগ সতর্কতা</li>
                <li>সহজ কৃষিঋণ</li>
                <li>ফসল ক্ষতির মূল্যায়ন</li>
                <li>নমনীয় কিস্তি ব্যবস্থা</li>
            </ul>
        </div>

    </div>
</div>


</body>
</html>
