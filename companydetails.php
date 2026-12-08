<?php
$companies = [
    ["ACI Agribusiness","logos/aci.png","https://www.aci-bd.com"],
    ["BRAC Seed & Agro","logos/brac.png","https://www.brac.net"],
    ["Lalteer Seed","logos/lalteerseed.png","https://www.lalteerseed.com"],
    ["PRAN Agro","logos/prang.png","https://www.pranfoods.net"],
    ["Square Agro","logos/square.png","https://www.squarepharma.com"],
    ["Supreme Seed","logos/supreme.png","https://supremeseed.com"],
    ["Teer Seed","logos/teer.png","https://www.citygroup.com.bd"],
    ["Fresh Agro","logos/fresh.png","https://www.meghnagroup.biz"],
    ["Igloo Agro","logos/igloo.png","https://www.igloobd.com"],
    ["Krishibid Group","logos/krishibid.png","https://krishibidgroup.com"],
    ["Aftab Bahumukhi","logos/aftab.png","#"],
    ["Kazi Farms","logos/kazi.png","https://kazifarms.com"],
    ["Confidence Agro","logos/confidence.png","#"],
    ["Paragon Agro","logos/paragon.png","#"],
    ["CP Bangladesh","logos/cp.png","#"],
    ["BD Agro","logos/bdagro.png","#"],
    ["Agrovet","logos/agrovet.png","#"],
    ["Nourish Agro","logos/nourish.png","#"],
    ["Golden Harvest Agro","logos/golden.png","#"],
    ["Navana Agro","logos/navana.png","#"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bangladesh Agricultural Companies</title>

<style>
body{
    font-family: Arial;
    background:#f2f4f7;
    padding:0px;
}

h2{
    text-align:center;
    margin-bottom:20px;
}

.slider{
    overflow:hidden;
    background:#fff;
    padding:20px 0;
    border-radius:20px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.slide-track{
    display:flex;
    width: max-content;
    animation: scroll 40s linear infinite;
}

.company{
    width:250px;
    text-align:center;
}

.company img{
    width:180px;
    height:120px;
    object-fit:contain;
    transition:transform 0.5 s;
}

.company img:hover{
    transform:scale(1.5);
}

.company p{
    margin-top:8px;
    font-size:14px;
    font-weight:bold;
}

@keyframes scroll{
    0%{ transform:translateX(15%); }
    100%{ transform:translateX(-50%); }
}
</style>
</head>

<body>

<h2>বাংলাদেশ এগ্রিকালচার কোম্পানি </h2>

<div class="slider">
    <div class="slide-track">

        <?php foreach($companies as $c): ?>
        <div class="company">
            <a href="<?= $c[2]; ?>" target="_blank">
                <img src="<?= $c[1]; ?>" alt="<?= $c[0]; ?>">
            </a>
            <p><?= $c[0]; ?></p>
        </div>
        <?php endforeach; ?>

        <!-- duplicate for smooth animation -->
        <?php foreach($companies as $c): ?>
        <div class="company">
            <a href="<?= $c[2]; ?>" target="_blank">
                <img src="<?= $c[1]; ?>" alt="<?= $c[0]; ?>">
            </a>
            <p><?= $c[0]; ?></p>
        </div>
        <?php endforeach; ?>

    </div>
</div>

</body>
</html>
