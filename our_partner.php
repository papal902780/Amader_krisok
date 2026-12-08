<?php
include "db_connect.php";

$success = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $company = $_POST['company_name'];
    $name    = $_POST['farmer_name'];
    $mobile  = $_POST['farmer_mobile'];
    $location= $_POST['farmer_location'];
    $needs   = $_POST['farmer_needs'];

    if (!$company || !$name || !$mobile || !$location || !$needs) {
        $error = "❌ All fields are required!";
    } else {
        $sql = "INSERT INTO our_partner
                (company_name, farmer_name, mobile, location, requirements)
                VALUES ('$company','$name','$mobile','$location','$needs')";
        if (mysqli_query($conn, $sql)) {
            $success = "✅ Your application has been submitted successfully to $company!";
        } else {
            $error = "❌ Database error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Agriculture Support Companies – Farmer Help Portal</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body { font-family: Arial; background: #eef5eb; margin: 0; padding: 20px; }
h1 { text-align: center; color: #2b6e2b; }
.company-card { background: #fff; padding: 16px; border-radius: 10px; margin-bottom: 18px; border:1px solid #cfd8cf; box-shadow:0 3px 10px rgba(0,0,0,0.05);}
.title { margin:0; font-size:22px; color:#2f7d2f;}
.services { margin:8px 0; color:#333;}
.apply-btn { background:#2f7d2f; color:#fff; padding:10px 14px; border:none; cursor:pointer; border-radius:6px;}
.apply-btn:hover { background:#256425;}
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; padding:20px;}
.modal-content { background:#fff; padding:20px; border-radius:10px; width:90%; max-width:400px;}
.close-btn { float:right; cursor:pointer; font-size:22px;}
input, textarea { width:100%; padding:10px; margin-top:6px; border-radius:6px; border:1px solid #bbb; }
.submit-btn { background:#1d5e1d; color:white; padding:10px; border:none; width:100%; border-radius:6px; cursor:pointer; margin-top:10px; }
.success { background:#d4edda; color:#155724; padding:10px; border-radius:6px; margin-bottom:15px; }
.error { background:#f8d7da; color:#721c24; padding:10px; border-radius:6px; margin-bottom:15px; }
</style>
</head>
<body>

<h1>Agricultural Companies Helping Farmers</h1>

<?php
if ($success) echo "<div class='success'>$success</div>";
if ($error) echo "<div class='error'>$error</div>";
?>

<div id="companyList"></div>

<!-- Modal Form -->
<div id="applyModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h3 id="companyTitle">Apply for Assistance</h3>

        <form method="post" id="applicationForm">
            <input type="hidden" id="companyInput" name="company_name">

            <label>Farmer Name</label>
            <input type="text" id="farmerName" name="farmer_name" required>

            <label>Mobile Number</label>
            <input type="text" id="farmerMobile" name="farmer_mobile" required>

            <label>Village, Post office, District</label>
            <input type="text" id="farmerLocation" name="farmer_location" required>

            <label>Your Requirement</label>
            <textarea id="farmerNeeds" name="farmer_needs" rows="4" required></textarea>

            <button type="submit" class="submit-btn">Submit Application</button>
        </form>
    </div>
</div>

<script>
// 10 Companies
const companies = [
    {name: "GreenField Agri Ltd.", services: "Seeds, Soil Testing, Fertilizers, Farmer Training"},
    {name: "HarvestTech Machinery", services: "Tractors, Power Tillers, Harvester Machines"},
    {name: "AquaIrrigate Pvt.", services: "Drip Irrigation, Water Pumps, Field Water Solutions"},
    {name: "BioGrow Organic", services: "Organic Fertilizers, Compost, Soil Health Boosters"},
    {name: "CropShield Insurance", services: "Crop Insurance, Weather Damage Support"},
    {name: "AgriFin Loans", services: "Low-interest Loans, Input Financing"},
    {name: "FreshLink Market", services: "Buyers Network, Market Price Info, Crop Selling Support"},
    {name: "SeedMasters", services: "High-yield Seeds, Hybrid Varieties"},
    {name: "ColdChain Logistics", services: "Cold Storage, Transport, Packaging"},
    {name: "SmartFarm Tech", services: "Mobile Crop Advisory, Pest Detection, Sensors"}
];

let selectedCompany = "";

function loadCompanies() {
    const container = document.getElementById("companyList");
    companies.forEach(c => {
        container.innerHTML += `
            <div class="company-card">
                <h2 class="title">${c.name}</h2>
                <p class="services"><strong>Services:</strong> ${c.services}</p>
                <button class="apply-btn" onclick="openModal('${c.name}')">Apply for Assistance</button>
            </div>
        `;
    });
}

function openModal(companyName) {
    selectedCompany = companyName;
    document.getElementById("companyTitle").innerText = "Apply for Assistance – " + companyName;
    document.getElementById("companyInput").value = companyName;
    document.getElementById("applyModal").style.display = "flex";
}

function closeModal() {
    document.getElementById("applyModal").style.display = "none";
}

loadCompanies();
</script>

</body>
</html>
