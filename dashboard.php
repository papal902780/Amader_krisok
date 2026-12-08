<?php
session_start();
include 'db_connect.php';

// Protect dashboard
if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$q = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Amader- Home</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
 body { margin:0; font-family:Arial, sans-serif; }
 .top-bar {
   background:#0b6623;
   color:white;
   padding:8px 20px;
   display:flex;
   justify-content:space-between;
   align-items:center;
   font-size:16px;
 }
 .top-bar i { margin-right:6px; }
 .navbar {
   background:white;
   padding:5px 20px;
   display:flex;
   justify-content:space-between;
   align-items:center;
   box-shadow:0 2px 5px rgba(0,0,0,0.1);
 }
 .navbar ul {
   list-style:none;
   display:flex;
   gap:20px;
 }
 .navbar ul li { cursor:pointer; }
 .donate-btn {
   background:#ffb300;
   color:white;
   padding:15px 20px;
   border-radius:5px;
 }

 .menu-icon{
  font-size:22px;
  cursor:pointer;
  margin-left:15px;
  color:#0b6623;
}

/* Background overlay */
.profile-overlay{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  background:rgba(0,0,0,0.5);
  display:none;
  z-index:3000;
}

/* Profile Form */
.profile-modal{
  background:#fff;
  width:420px;
  max-height:80vh;        
  overflow-y:auto;          
  margin:60px auto;
  padding:25px;
  border-radius:10px;
  position:relative;
}


.profile-modal h2{
  text-align:center;
  color:#0b6623;
}

.close-btn{
  position:absolute;
  top:10px;
  right:15px;
  font-size:22px;
  cursor:pointer;
}

.profile-img{
  width:120px;
  height:120px;
  border-radius:50%;
  object-fit:cover;
  display:block;
  margin:10px auto;
}

.profile-info p{
  font-size:15px;
  margin:6px 0;
}

.profile-info span{
  font-weight:bold;
}

.profile-actions a, 
.profile-actions button{
  display:block;
  width:100%;
  margin-top:10px;
  padding:10px;
  text-align:center;
  border:none;
  border-radius:5px;
  cursor:pointer;
  text-decoration:none;
  color:white;
}

.edit-btn{ background:#0b6623; }
.logout-btn{ background:#ff4d4d; }


 
 .announcement {
   background:#0b6623;
   color:white;
   text-align:center;
   padding:2px;
   font-size:16px;

   
 }
 .hero {
   position:relative;
   background:url('field.jpg') center/cover no-repeat;
   height:400px;
   display:flex;
   justify-content:center;
   align-items:center;
 }
 .hero-box {
   background:rgba(255,255,255,0.7);
   padding:30px;
   border-radius:10px;
   text-align:center;
   max-width:500px;
 }
 .hero button {
   background:#0b6623;
   color:white;
   padding:12px 25px;
   margin-top:15px;
   border:none;
   border-radius:30px;
   cursor:pointer;
   font-size:16px;
 }
 .feedback {
   position:fixed;
   right:0;
   top:50%;
   transform:translateY(-50%);
   background:#0b6623;
   color:white;
   padding:12px;
   writing-mode:vertical-rl;
   text-orientation:mixed;
   border-radius:5px 0 0 5px;
 }

 .dropdown { position: relative; }
.dropdown-menu {
  position: absolute;
  top: 15px;
  left: 0;
  background: white;
  list-style: none;
  padding: 10px 0;
  width: 200px;
  display: none !important;
  box-shadow: 0 3px 5px rgba(0,0,0,0.2);
  z-index: 999;
} 
.dropdown-menu li { padding:8px 15px; }
.dropdown-menu li a { text-decoration:none; color:black; }
.dropdown:hover .dropdown-menu {
  display: block !important;
}

ul li a{
    text-decoration: none;
    color: inherit;         
}


</style>
</head>
<body>

<style>
  body {
    background-image: url('add.jpg');
  background-size: cover;  
  background-position: center;
  background-repeat: no-repeat;
  max-width: 1920px;  
  height: 100vh;
  }
</style>


<div class="top-bar">
  <div><i class="fa fa-phone"></i> (+088) 017230 85 830  ;  <i class="fa fa-envelope"></i> info@amader_krisok.org</div>
  <div>
    <i class="fab fa-facebook"></i>
    <i class="fab fa-twitter"></i>
    <i class="fab fa-linkedin"></i>
    <i class="fab fa-youtube"></i>
  </div>
</div>

<div class="navbar">
  <h2 style="color:#0b6623"><img src="logo1.png" style="height:40px; margin-right:0px;">Amader-Krisok</h2>
  <ul>
    <li>Home</li>
   <li class="dropdown">About Us
  <ul class="dropdown-menu">
    <li><a href="who_we_are.php">Who We Are</a></li>
    <li><a href="our_team.php">Our Team</a></li>
    <li><a href="our_partner.php">Our Partner</a></li>
    <li><a href="award.php">Awards & Recognition</a></li>
  </ul>
</li>
    <li class="dropdown">Services
  <ul class="dropdown-menu">
    <li><a href="farmer_project.php">Farmer project</a></li>
    <li><a href="loan_system.php">Loan</a></li>
    <li><a href="fertilizer.php">Fertilizers and pesticides</a></li>
    <li><a href="agri_instument.php">Agricultural Machinary</a></li>
    <li><a href="sell.php">Sell</a></li>
    <li><a href="store_details.php">Storages</a></li>
    <li><a href="https://dam.gov.bd/">Daily Rate</a></li>
    <li><a href="advices.php">Advices</a></li>
    
  </ul>
</li>

<li><a href="news.php">News</a></li>
    
    <li class="dropdown">Events
  <ul class="dropdown-menu">
    <li><a href="#">Nobanno</a></li>
    <li><a href="#">Village mela</a></li>
    <li><a href="training.php">Training</a></li>
    <li><a href="weather.php">Weather</a></li>
    <li><a href="self_safe.php">Self safe</a></li>
  </ul>
</li>
    
    <li>Careers</li>
    
    <li class="dropdown">Our Work
  <ul class="dropdown-menu">
    <li><a href="gallery.php">Gallery</a></li>
    <li><a href="#">Video</a></li>
    <li><a href="my_bookings.php">my booking</a></li>
    <li><a href="companydetails.php">Company details </a></li>
    <li><a href="#">Leader of Farmer</a></li>
    <li><a href="educational.php">Educational</a></li>
  </ul>
</li>

    <li><a href="contack_us.php">Contact Us</a></li>
  </ul>

<div class="donate-btn" onclick="window.location.href='donate.php'">
  DONATE
</div>
 
  <div class="menu-icon" onclick="openProfile()">
  <i class="fa fa-bars"></i>

</div>


</div>

<div class="announcement">
    
<p class="slide-text">   
 We are excited to share our Annual Report for 2026!</p> </div>

<div class="hero">
  <div class="hero-box">
    <h2>Sow Seeds of Hope</h2>
    <p>Join us and make a difference! Use modern machinery in your agriculture that will help create a brighter future.</p>
    <a href="Registration.php">
    <button>Registration Now</button>
    </a>
  </div>
</div>

<div class="feedback">Feedback</div>



<div class="profile-overlay" id="profileBox">
  <div class="profile-modal">

    <span class="close-btn" onclick="closeProfile()">×</span>
    <h2>My Profile</h2>


    <img src="<?php 
  if(!empty($user['photo'])){ 
    echo $user['photo']; 
  } else { 
    echo 'uploads/default.png'; 
  } 
?>" class="profile-img">


    <!-- Photo Upload -->
    <form action="upload_photo.php" method="post" enctype="multipart/form-data">
      <input type="file" name="photo" required>
      <button type="submit" class="edit-btn">Upload Photo</button>
    </form>

    <hr>

    <!-- User Info -->
    <div class="profile-info">
      <p><span>Name:</span> <?php echo $user['fullname']; ?></p>
      <p><span>Email:</span> <?php echo $user['email']; ?></p>
      <p><span>Phone:</span> <?php echo $user['phone']; ?></p>
      <p><span>Gender:</span> <?php echo $user['gender']; ?></p>
      <p><span>Nationality:</span> <?php echo $user['nationality']; ?></p>
      <p><span>NID:</span> <?php echo $user['nid']; ?></p>
      <p><span>Division:</span> <?php echo $user['division']; ?></p>
      <p><span>District:</span> <?php echo $user['district']; ?></p>
      <p><span>Post Office:</span> <?php echo $user['postoffice']; ?></p>
      <p><span>Village:</span> <?php echo $user['village']; ?></p>
      <p><span>family Member:</span> <?php echo $user['family']; ?></p>
      <p><span>Cropland:</span> <?php echo $user['cropland']; ?> acre</p>
      <p><span>Country:</span> <?php echo $user['country']; ?></p>
      
    </div>

    <div class="profile-actions">
      <a href="Registration.php" class="edit-btn">Edit Profile</a>
      <a href="logout.php" class="logout-btn">Logout</a>
    </div>

  </div>
</div>



<script>
function openProfile(){
  document.getElementById("profileBox").style.display="block";
}
function closeProfile(){
  document.getElementById("profileBox").style.display="none";
}
</script>


<?php include('gallery.php'); ?>
<?php include('educational.php'); ?>
<?php include('companydetails.php'); ?>
<?php include('training.php'); ?>
<?php include('award.php'); ?>


<footer style="background:#071e07; color:white; padding:40px 60px; display:flex; justify-content:space-between;">
  <div style="width:30%;">
    <h2 style="color:#3bd640; display:flex; align-items:center;"><img src="logo1.png" style="height:95px; margin-right:10px;"> Amader_Krisok</h2>
    <p>Committed to making agri-food research and innovation more effective and sustainable to help farmers improve their livelihoods.</p>
    <div style="margin-top:15px; font-size:22px; display:flex; gap:15px;">
      <i class="fab fa-twitter"></i>
      <i class="fab fa-facebook"></i>
      <i class="fab fa-youtube"></i>
      <i class="fab fa-linkedin"></i>
    </div>
  </div>

  <div style="width:25%;">
    <h3>Address</h3>
    <p>Main Office</p>
    <p>Gazipur City, Road -60,Gazipur</p>
    <p>House no 450,Joydebpur</p>
    <p>Sub Office</p>
    <p>Rangpur city,Super Market, Rangpur</p>
    <button style="background:#ffb300; color:white; border:none; padding:10px 20px; margin-top:10px; border-radius:5px; cursor:pointer;"><a href="donate.php">DONATE</a></button>
    <p style="margin-top:10px; color:#78c8ff; cursor:pointer;">Give now from your Donor-Advised Fund</p>
  </div>

  <div style="width:30%;">
    <h3>Contact Us</h3>
    <p><i class="fa fa-phone"></i> (+088) 017230 85 830 </p>
    <p><i class="fa fa-envelope"></i> info@amader_krisok.org</p>
    <p><i class="fa fa-map-marker"></i> CREATS International, Bangladesh agricultural organization</p>
    <p>EIN Tax ID No: 93-1487337</p>
  </div>
</footer>

</body>
</html>

