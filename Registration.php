<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST['role'] ?? 'user';

    // কমন ইনফরমেশন (যা দুই টেবিল বা উভয় ফর্মেই আছে)
    $email       = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $password    = mysqli_real_escape_string($conn, $_POST['password'] ?? '');
    $division    = mysqli_real_escape_string($conn, $_POST['division'] ?? '');
    $district    = mysqli_real_escape_string($conn, $_POST['district'] ?? '');
    $postoffice  = mysqli_real_escape_string($conn, $_POST['postoffice'] ?? '');
    $village     = mysqli_real_escape_string($conn, $_POST['village'] ?? '');
    $country     = mysqli_real_escape_string($conn, $_POST['country'] ?? '');

    if ($role === 'user') {
        // কৃষকের জন্য ব্যক্তিগত ডাটা
        $fullname    = mysqli_real_escape_string($conn, $_POST['fullname'] ?? '');
        $phone       = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
        $gender      = mysqli_real_escape_string($conn, $_POST['gender'] ?? '');
        $dob         = mysqli_real_escape_string($conn, $_POST['dob'] ?? '');
        $nationality = mysqli_real_escape_string($conn, $_POST['nationality'] ?? '');
        $nid         = mysqli_real_escape_string($conn, $_POST['nid'] ?? '');
        $family      = mysqli_real_escape_string($conn, $_POST['family'] ?? '');
        $cropland    = mysqli_real_escape_string($conn, $_POST['cropland'] ?? '');

        $sql = "INSERT INTO users 
        (fullname, email, password, phone, gender, dob, nationality, nid, division, district, postoffice, village, family, cropland, country)
        VALUES 
        ('$fullname','$email','$password','$phone','$gender','$dob','$nationality','$nid','$division','$district','$postoffice','$village','$family','$cropland','$country')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Farmer Registration Successful!'); window.location.href='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }

    } else if ($role === 'storage_owner') {
        // কোল্ড স্টোরেজের জন্য প্রাতিষ্ঠানিক ডাটা
        $storage_name = mysqli_real_escape_string($conn, $_POST['storage_name'] ?? '');
        $helpline     = mysqli_real_escape_string($conn, $_POST['helpline'] ?? ''); // হেল্পলাইন ফোন
        $license_no   = mysqli_real_escape_string($conn, $_POST['license_no'] ?? '');
        $capacity     = mysqli_real_escape_string($conn, $_POST['capacity'] ?? '');
        $storage_area = mysqli_real_escape_string($conn, $_POST['storage_area'] ?? '');

        // স্টোরেজ টেবিলে ইনসার্ট (status ডিফল্ট 'pending' থাকবে)
        $sql = "INSERT INTO cold_storages 
        (storage_name, email, password, helpline, license_no, capacity, division, district, postoffice, village, storage_area, country, status)
        VALUES 
        ('$storage_name','$email','$password','$helpline','$license_no','$capacity','$division','$district','$postoffice','$village','$storage_area','$country','pending')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('আপনার স্টোরেজ আবেদনটি সফল হয়েছে! অ্যাডমিন অনুমোদন করার পর লগইন করতে পারবেন।'); window.location.href='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dynamic Registration Form</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-image: url('ddd.jpg');
  background-size: cover;
  background-position: center;
  margin: 0;
  padding: 20px;
  min-height: 100vh;
}

form {
  background-color: rgba(250,237,237,0.9);
  padding: 25px;
  border-radius: 10px;
  max-width: 450px;
  margin: auto;
}

label {
  display: block;
  margin-top: 15px;
  font-weight: bold;
  color: #333;
}

input, select {
  width: 100%;
  padding: 8px;
  margin-top: 5px;
  box-sizing: border-box;
}

.gender {
  display: flex;
  gap: 10px;
  margin-top: 5px;
}
.gender label {
  font-weight: normal;
  margin-top: 0;
}

button {
  margin-top: 25px;
  width: 100%;
  padding: 10px;
  background: #007bff;
  color: white;
  border: none;
  border-radius: 5px;
  font-size: 16px;
  cursor: pointer;
}
button:hover {
  background: #0056b3;
}

.login-link {
  margin-top: 15px;
  text-align: center;
}

.hidden-section {
  display: none;
}
.section-title {
  margin-top: 20px;
  padding-bottom: 5px;
  border-bottom: 2px solid #007bff;
  color: #007bff;
  font-size: 16px;
}
</style>
</head>
<body>

<form method="post">
<h2>Registration Data</h2>

<!-- অ্যাকাউন্ট টাইপ ড্রপডাউন -->
<label style="color: #0056b3; font-size: 16px;">Register As (নিবন্ধনের ধরন)</label>
<select name="role" id="roleSelect" required>
  <option value="user">Farmer / General User (কৃষক)</option>
  <option value="storage_owner">Cold Storage Owner (স্টোরেজ মালিক)</option>
</select>

<!-- অ্যাকাউন্টের মূল ক্রেডেনশিয়াল (কমন ফিল্ড) -->
<label>Email Address</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>


<!-- 🌾 সেকশন ১: শুধুমাত্র ইউজার (কৃষক) এর ব্যক্তিগত ডাটা -->
<div id="farmerSection">
  <h3 class="section-title">Farmer Personal Information</h3>
  
  <label>Full Name</label>
  <input type="text" name="fullname" id="fullnameInput" required>

  <label>Phone Number</label>
  <input type="tel" name="phone" id="phoneInput" required>

  <label>Gender</label>
  <div class="gender">
    <label><input type="radio" name="gender" value="Male" checked> Male</label>
    <label><input type="radio" name="gender" value="Female"> Female</label>
  </div>

  <label>Date of Birth</label>
  <input type="date" name="dob">

  <label>Nationality</label>
  <input type="text" name="nationality" value="Bangladeshi">

  <label>NID (জাতীয় পরিচয়পত্র)</label>
  <input type="text" name="nid" id="nidInput" required>

  <label>Family Members</label>
  <input type="number" name="family">

  <label>Cropland (acres)</label>
  <input type="text" name="cropland">
</div>


<!-- 🏢 সেকশন ২: শুধুমাত্র কোল্ড স্টোরেজ এর প্রাতিষ্ঠানিক ডাটা -->
<div id="storageSection" class="hidden-section">
  <h3 class="section-title">Cold Storage Business Details</h3>
  
  <label>Cold Storage Name (স্টোরেজের নাম)</label>
  <input type="text" name="storage_name" id="storageNameInput">

  <!-- আপনার চমৎকার আইডিয়া অনুযায়ী হেল্পলাইন নম্বর -->
  <label>Help Line Phone Number (হেল্পলাইন নম্বর)</label>
  <input type="tel" name="helpline" id="helplineInput" placeholder="কৃষকদের যোগাযোগের জন্য নম্বর">

  <label>Trade License / Business Register No (ট্রেড লাইসেন্স)</label>
  <input type="text" name="license_no" id="licenseInput">

  <label>Total Capacity (Metric Tons) (ধারণক্ষমতা টনে)</label>
  <input type="number" name="capacity" id="capacityInput">

  <label>Storage Specific Address (হোল্ডিং/রোড/মৌজা নং)</label>
  <input type="text" name="storage_area" placeholder="লোকেশন সহজে ট্র্যাক করার জন্য">
</div>


<!-- লোকেশন বা ঠিকানা (কমন ফিল্ড—যা দুই পক্ষকেই দিতে হবে) -->
<h3 class="section-title">Address / ঠিকানা</h3>
<label>Division</label>
<select name="division" required>
  <option value="">Select</option>
  <option>Dhaka</option>
  <option>Rangpur</option>
  <option>Barishal</option>
  <option>Chattogram</option>
  <option>Rajshahi</option>
  <option>Khulna</option>
  <option>sylhet</option>
  <option>Mymensingh</option>
</select>

<label>District</label>
<select name="district" required>
    <option value="">Select</option>
    <!-- ... আপনার ডিস্ট্রিক্ট অপশনগুলো এখানে আছে ... -->
    <option>Dhaka</option>
    <option>Gazipur</option>
    <option>Bogura</option>
    <option>Rangpur</option>
    <!-- (অন্যান্য জেলার অপশনগুলো কোডে রেখে দেবেন) -->
</select>

<label>Post Office</label>
<input type="text" name="postoffice">

<label>Village</label>
<input type="text" name="village">

<label>Country</label>
<select name="country">
  <option>Bangladesh</option>
  <option>India</option>
  <option>USA</option>
  <option>UK</option>
</select>

<button type="submit">Register</button>

<div class="login-link">
    Already have an account?
    <a href="login.php">Login Here</a>
</div>

</form>

<!-- ⚡ জাভাস্ক্রিপ্ট কোড যা ড্রপডাউন অনুযায়ী রিকোয়ার্ড ফিল্ড টগল করবে -->
<script>
const roleSelect = document.getElementById('roleSelect');
const farmerSection = document.getElementById('farmerSection');
const storageSection = document.getElementById('storageSection');

// ইনপুট এলিমেন্টসমূহ
const fullnameInput = document.getElementById('fullnameInput');
const phoneInput = document.getElementById('phoneInput');
const nidInput = document.getElementById('nidInput');

const storageNameInput = document.getElementById('storageNameInput');
const helplineInput = document.getElementById('helplineInput');
const licenseInput = document.getElementById('licenseInput');
const capacityInput = document.getElementById('capacityInput');

roleSelect.addEventListener('change', function() {
    if (this.value === 'user') {
        farmerSection.classList.remove('hidden-section');
        storageSection.classList.add('hidden-section');
        
        // কৃষক ফিল্ড রিকোয়ার্ড অন
        fullnameInput.setAttribute('required', '');
        phoneInput.setAttribute('required', '');
        nidInput.setAttribute('required', '');
        
        // স্টোরেজ ফিল্ড রিকোয়ার্ড অফ
        storageNameInput.removeAttribute('required');
        helplineInput.removeAttribute('required');
        licenseInput.removeAttribute('required');
        capacityInput.removeAttribute('required');
    } else if (this.value === 'storage_owner') {
        storageSection.classList.remove('hidden-section');
        farmerSection.classList.add('hidden-section');
        
        // স্টোরেজ ফিল্ড রিকোয়ার্ড অন
        storageNameInput.setAttribute('required', '');
        helplineInput.setAttribute('required', '');
        licenseInput.setAttribute('required', '');
        capacityInput.setAttribute('required', '');
        
        // কৃষক ফিল্ড রিকোয়ার্ড অফ
        fullnameInput.removeAttribute('required');
        phoneInput.removeAttribute('required');
        nidInput.removeAttribute('required');
    }
});
</script>

</body>
</html>