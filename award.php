<?php
$awards = [
    ["Agri and Farming Award","ATN News","logos/atn.png","https://www.atnnews.tv"],
    ["Impact Measurement Certificate","Google Startup","logos/google.png","https://startup.google.com"],
    ["ICT Startup of the Year","The Daily Star","logos/dailystar.png","https://www.thedailystar.net"],
    ["Seedstars World Competition","Seedstars Asia","logos/seedstars.png","https://www.seedstars.com"],
    ["SC & Channel i Agro Award","SC & Channel i","logos/agroaward.png","https://www.sc.com"],
    ["Tally MSME Honours","Tally Solutions","logos/tally.png","https://tallysolutions.com"]
];
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>পুরস্কার ও স্বীকৃতি</title>

<style>
body{
    font-family: Arial, sans-serif;
    background:#FFFADA;
    margin:0;
    padding:0;
}

.section{
    max-width:1000px;
    margin:60px auto;
    text-align:center;
}

.section h2{
    margin-bottom:40px;
}

.awards{
    display:grid;
    grid-template-columns: repeat(3, 1fr); /* max 3 per row */
    gap:30px;
    justify-items:center;
}

.award{
    background:#fff;
    width:100%;
    max-width:260px;
    padding:25px 15px;
    border-radius:18px;
    box-shadow:0 5px 14px rgba(0,0,0,0.15);
    transition:transform 0.3s ease;
}

.award:hover{
    transform:translateY(-6px);
}

.award img{
    width:120px;
    height:120px;
    object-fit:contain;
    margin-bottom:15px;
}

.award h4{
    margin:6px 0 4px;
    font-size:16px;
}

.award p{
    margin:0;
    font-size:13px;
    color:#555;
}

/* Responsive */
@media(max-width:900px){
    .awards{ grid-template-columns: repeat(2, 1fr); }
}

@media(max-width:550px){
    .awards{ grid-template-columns: 1fr; }
}
</style>
</head>

<body>

<div class="section">
    <h2> পুরস্কার ও স্বীকৃতি</h2>

    <div class="awards">
        <?php foreach($awards as $a): ?>
        <div class="award">
            <a href="<?= $a[3]; ?>" target="_blank">
                <img src="<?= $a[2]; ?>" alt="<?= $a[0]; ?>">
            </a>
            <h4><?= $a[0]; ?></h4>
            <p><?= $a[1]; ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
