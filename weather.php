<?php
$bangladesh = [
    "ঢাকা" => [
        "ঢাকা" => "Dhaka",
        "গাজীপুর" => "Gazipur",
        "নারায়ণগঞ্জ" => "Narayanganj",
        "নরসিংদী" => "Narsingdi",
        "মুন্সিগঞ্জ" => "Munshiganj",
        "মানিকগঞ্জ" => "Manikganj",
        "টাঙ্গাইল" => "Tangail"
    ],
    "চট্টগ্রাম" => [
        "চট্টগ্রাম" => "Chittagong",
        "কক্সবাজার" => "Cox's Bazar",
        "কুমিল্লা" => "Comilla",
        "নোয়াখালী" => "Noakhali",
        "ফেনী" => "Feni"
    ],
    "রাজশাহী" => [
        "রাজশাহী" => "Rajshahi",
        "নাটোর" => "Natore",
        "নওগাঁ" => "Naogaon",
        "চাঁপাইনবাবগঞ্জ" => "Chapainawabganj"
    ],
    "খুলনা" => [
        "খুলনা" => "Khulna",
        "যশোর" => "Jessore",
        "বাগেরহাট" => "Bagerhat",
        "সাতক্ষীরা" => "Satkhira"
    ],
    "বরিশাল" => [
        "বরিশাল" => "Barisal",
        "ভোলা" => "Bhola",
        "পটুয়াখালী" => "Patuakhali"
    ],
    "সিলেট" => [
        "সিলেট" => "Sylhet",
        "মৌলভীবাজার" => "Moulvibazar",
        "হবিগঞ্জ" => "Habiganj"
    ],
    "রংপুর" => [
        "রংপুর" => "Rangpur",
        "দিনাজপুর" => "Dinajpur",
        "কুড়িগ্রাম" => "Kurigram"
    ],
    "ময়মনসিংহ" => [
        "ময়মনসিংহ" => "Mymensingh",
        "জামালপুর" => "Jamalpur",
        "নেত্রকোনা" => "Netrokona"
    ]
];
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>বাংলাদেশের লাইভ আবহাওয়া</title>
<style>
body {
    font-family: Arial;
    background:#f2f2f2;
    text-align:center;
    padding:40px;
}

/* Dashboard Button */
.dashboard-btn{
    position: fixed;
    top: 20px;
    left: 20px;
    background: #007BFF;
    color: #fff;
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}
.dashboard-btn:hover{
    background:#0056b3;
}

select {
    padding:10px;
    font-size:16px;
    margin:10px;
}
</style>
</head>
<body>

<!-- Dashboard Back Button -->
<a href="dashboard.php" class="dashboard-btn">Dashboard</a>

<h1>বাংলাদেশের জেলা অনুযায়ী লাইভ আবহাওয়া</h1>

<select id="division" onchange="loadDistricts()">
    <option value="">-- বিভাগ নির্বাচন করুন --</option>
    <?php foreach($bangladesh as $div => $d): ?>
        <option value="<?= $div ?>"><?= $div ?></option>
    <?php endforeach; ?>
</select>

<select id="district" onchange="goWeather()">
    <option value="">-- জেলা নির্বাচন করুন --</option>
</select>

<script>
var data = <?php echo json_encode($bangladesh); ?>;

function loadDistricts(){
    let div = division.value;
    district.innerHTML = '<option value="">--জেলা নির্বাচন করুন --</option>';
    if(data[div]){
        for(let d in data[div]){
            let opt = document.createElement("option");
            opt.value = data[div][d];
            opt.text = d;
            district.appendChild(opt);
        }
    }
}

function goWeather(){
    let city = district.value;
    if(city){
        let url = "https://openweathermap.org/find?q=" + city + ",BD";
        window.open(url, "_blank");
    }
}
</script>

</body>
</html>
