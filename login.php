<?php
session_start();
include 'db_connect.php';

$error = "";

if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = $_POST['role'];   // admin, user, or storage_owner

    if ($role == "admin") {
        $sql = "SELECT * FROM admins WHERE email='$email'";
    } else if ($role == "storage_owner") {
        $sql = "SELECT * FROM cold_storages WHERE email='$email'";
    } else {
        $sql = "SELECT * FROM users WHERE email='$email'";
    }

    $result = mysqli_query($conn, $sql);
    $user   = mysqli_fetch_assoc($result);

    // ১. চেক করা হচ্ছে ইউজার ডাটাবেজে আছে কিনা
    // ২. isset() দিয়ে দেখা হচ্ছে 'password' কলামটি অ্যারেতে আছে কিনা
    if ($user && isset($user['password']) && $password == $user['password']) {
        
        // ⚠️ কোল্ড স্টোরেজ মালিকদের জন্য 'status' অ্যাপ্রুভড কিনা তা চেক করার লজিক
        if ($role == "storage_owner" && isset($user['status']) && $user['status'] == "pending") {
            $error = "আপনার অ্যাকাউন্টটি এখনও পেন্ডিং আছে। অ্যাডমিন অ্যাপ্রুভ করার পর লগইন করতে পারবেন।";
        } else {
            // সেশন ডাটা সেট করা
            $_SESSION['email'] = $user['email'];
            $_SESSION['role']  = $role;
            
            // 📌 সবচেয়ে গুরুত্বপূর্ণ: স্টোর মালিকের জন্য storage_id সেশনে সেট করা
            if (isset($user['id'])) {
                $_SESSION['storage_id'] = $user['id'];
            }
            if (isset($user['storage_name'])) {
                $_SESSION['storage_name'] = $user['storage_name'];
            }
            
            // রোল অনুযায়ী রেসপেক্টিভ ড্যাশবোর্ডে পাঠানো
            if ($role == "admin") {
                header("Location: admin_dashboard.php");
            } else if ($role == "storage_owner") {
                header("Location: profile.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        }
        
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{
background:url('ddd.jpg') no-repeat center center fixed;
background-size:cover;
display:flex;justify-content:center;align-items:center;height:100vh;
}
body::before{
content:'';position:absolute;top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.4);
}
.login-container{
background:rgba(250,237,237,0.8);
padding:2rem;border-radius:1rem;width:400px;z-index:1;
}
h2{text-align:center;margin-bottom:1rem;}
.form-group{margin-bottom:1rem;}
label{display:block;margin-bottom:5px;}
input,select{
width:100%;padding:10px;border-radius:6px;border:1px solid #ccc;
}
.btn{
width:100%;padding:10px;background:#2563eb;color:#fff;
border:none;border-radius:6px;cursor:pointer;
}
.error{color:red;margin-bottom:10px;text-align:center;font-size:14px;}
.register-link{text-align:center;margin-top:10px;}
</style>
</head>

<body>

<div class="login-container">
<h2>Login</h2>

<?php if($error!=""){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST" action="">

<div class="form-group">
<label>Login As</label>
<select name="role" required>
    <option value="">-- Select --</option>
    <option value="user">Farmer / General User (কৃষক)</option>
    <option value="storage_owner">Cold Storage Owner (স্টোরেজ মালিক)</option>
    <option value="admin">Admin</option>
</select>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit" name="login" class="btn">Login</button>

<div class="register-link">
    Don’t have an account?
    <a href="registration.php">Register Now</a>
</div>

</form>
</div>

</body>
</html>