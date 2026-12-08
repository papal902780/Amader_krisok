<?php

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6f8;
}

h1{
    text-align:center;
    padding:30px 10px;
    margin:0;
    font-size:34px;
}

.container{
    max-width:1100px;
    margin:auto;
    padding:20px;
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap:30px;
}

.card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition: transform 0.4s, box-shadow 0.4s;
}


.card h2{
    margin-top:0;
    font-size:24px;
}

.designation{
    color:#2e7d32;
    font-weight:bold;
    margin-bottom:10px;
}

.bio{
    font-size:14px;
    line-height:1.6;
    color:#555;
    margin-bottom:15px;
}

.info{
    font-size:14px;
    margin-bottom:8px;
}

.info strong{
    color:#333;
}

.links a{
    display:inline-block;
    margin-right:12px;
    text-decoration:none;
    font-size:14px;
    color:#1565c0;
}

.links a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>

<h1>Contact Us</h1>

<div class="container">

    <!-- Person 1 -->
    <div class="card">
        <h2>Papal Chandro</h2>
        <div class="designation">Project Coordinator</div>

        <div class="bio">
            Papal sarkar has over 5 years of experience in agricultural
            development projects and farmer training programs across Bangladesh.
        </div>

        <div class="info"><strong>Address:</strong> Rangpur, Bangladesh</div>
        <div class="info"><strong>Email:</strong> papal@gmail.com</div>
        <div class="info"><strong>Website:</strong> www.amader_krisok.com</div>

        <div class="links">
            <a href="#" target="_blank">Facebook</a>
            <a href="#" target="_blank">LinkedIn</a>
            <a href="#" target="_blank">Website</a>
        </div>
    </div>

    <!-- Person 2 -->
    <div class="card">
        <h2>Ms. Jobieyda Akter</h2>
        <div class="designation">Training & Outreach Manager</div>

        <div class="bio">
            Jobieyda Akter works closely with rural farmers, focusing on modern
            farming techniques, sustainability, and women empowerment in agriculture.
        </div>

        <div class="info"><strong>Address:</strong> Rajshahi, Bangladesh</div>
        <div class="info"><strong>Email:</strong> Jobieyda@gmail.com</div>
        <div class="info"><strong>Website:</strong> www.amader_krisok.org</div>

        <div class="links">
            <a href="#" target="_blank">Facebook</a>
            <a href="#" target="_blank">LinkedIn</a>
            <a href="#" target="_blank">Website</a>
        </div>
    </div>

</div>

</body>
</html>
