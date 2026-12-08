<?php
// DB connection
include "db_connect.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Farmer Info
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = (int)$_POST['age'];
    $profession = mysqli_real_escape_string($conn, $_POST['profession']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $project_title = mysqli_real_escape_string($conn, $_POST['project_title']);

    // File Upload
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {

        $file_name = time() . "_" . basename($_FILES['pdf_file']['name']);
        $file_size = $_FILES['pdf_file']['size'];
        $file_tmp  = $_FILES['pdf_file']['tmp_name'];
        $file_ext  = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = ['pdf'];

        if (!in_array($file_ext, $allowed)) {
            $error = " শুধু PDF ফাইল আপলোড করা যাবে।";
        } elseif ($file_size > 5 * 1024 * 1024) { // 5MB limit
            $error = " ফাইল আকার ৫MB এর বেশি হতে পারবে না।";
        } else {
            $upload_dir = "uploads/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            if (move_uploaded_file($file_tmp, $upload_dir . $file_name)) {
                // Insert to DB
                $sql = "INSERT INTO farmer_project
                        (name, age, profession, address, phone, project_title, pdf_file) 
                        VALUES ('$name', '$age', '$profession', '$address', '$phone', '$project_title', '$file_name')";

                if (mysqli_query($conn, $sql)) {
                    $success = " Project successfully submitted!";
                } else {
                    $error = " ডাটাবেসে সমস্যা: " . mysqli_error($conn);
                }
            } else {
                $error = " ফাইল আপলোড করতে সমস্যা হয়েছে।";
            }
        }

    } else {
        $error = "PDF ফাইল আপলোড করা প্রয়োজন।";
    }
}
?>

<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title>Farmer Project Submission</title>
<style>
body{font-family:Arial;background:#f4f8f4;padding:20px;}
.container{max-width:600px;margin:auto;background:#fff;padding:25px;border-radius:10px;}
h2{text-align:center;color:#2e7d32;}
input,textarea,select{width:100%;padding:10px;margin:8px 0;border-radius:5px;border:1px solid #ccc;}
button{padding:12px;width:100%;background:#2e7d32;color:#fff;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#1b5e20;}
.success{color:green;text-align:center;}
.error{color:red;text-align:center;}
</style>
</head>
<body>

<div class="container">
<h2>Farmer Project Submission Form</h2>

<?php
if($success) echo "<p class='success'>$success</p>";
if($error) echo "<p class='error'>$error</p>";
?>

<form action="" method="post" enctype="multipart/form-data">
    <label>Farmer Name</label>
    <input type="text" name="name" required>

    <label>Age</label>
    <input type="number" name="age" required min="18">

    <label>Profession</label>
    <input type="text" name="profession" required>

    <label>Address</label>
    <textarea name="address" required></textarea>

    <label>Phone Number</label>
    <input type="text" name="phone" required pattern="[0-9+]{8,20}" title="Only numbers and + allowed">

    <label>Project Title</label>
    <input type="text" name="project_title" required>

    <label>Upload PDF (Max 5MB)</label>
    <input type="file" name="pdf_file" accept=".pdf" required>

    <button type="submit">Submit Project</button>
</form>
</div>

</body>
</html>
