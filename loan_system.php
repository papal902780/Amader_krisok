<?php
include "db_connect.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = $_POST['name'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $nid    = $_POST['nid'];
    $amount = $_POST['loan_amount'];
    $bank   = $_POST['bank_account'];
    $farm   = $_POST['farm_details'];
    $reason = $_POST['loan_reason'];
    $period = $_POST['loan_period'];

    // Allowed formats
    $allowedExt = ['jpg', 'jpeg', 'png'];
    $allowedMime = ['image/jpeg', 'image/png'];

    // PHOTO
    $photoName = $_FILES['photo']['name'];
    $photoTmp  = $_FILES['photo']['tmp_name'];
    $photoExt  = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));
    $photoMime = mime_content_type($photoTmp);

    // SIGNATURE
    $signName = $_FILES['signature']['name'];
    $signTmp  = $_FILES['signature']['tmp_name'];
    $signExt  = strtolower(pathinfo($signName, PATHINFO_EXTENSION));
    $signMime = mime_content_type($signTmp);

    //  Validate photo
    if (!in_array($photoExt, $allowedExt) || !in_array($photoMime, $allowedMime)) {
        $error = "Photo must be JPG or PNG only.";
    }

    // Validate signature
    elseif (!in_array($signExt, $allowedExt) || !in_array($signMime, $allowedMime)) {
        $error = " Signature must be JPG or PNG only.";
    }

    else {
        // Rename files
        $photoNew = time() . "_photo." . $photoExt;
        $signNew  = time() . "_sign." . $signExt;

        $photoPath = "uploads/" . $photoNew;
        $signPath  = "uploads/" . $signNew;

        if (
            move_uploaded_file($photoTmp, $photoPath) &&
            move_uploaded_file($signTmp, $signPath)
        ) {

            $sql = "INSERT INTO loans
            (farmer_name, contact, address, nid, loan_amount, bank_account, photo, signature, farm_details, loan_reason, loan_period)
            VALUES
            ('$name','$contact','$address','$nid','$amount','$bank','$photoNew','$signNew','$farm','$reason','$period')";

            if (mysqli_query($conn, $sql)) {
                $success = "✅ Loan application submitted successfully!";
            } else {
                $error = "❌ Database error!";
            }

        } else {
            $error = "❌ File upload failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Loan Application</title>
<style>
body { font-family: Arial; background:#f2f2f2; }
.container {
    max-width:600px; margin:40px auto; background:#fff;
    padding:25px; border-radius:10px;
}
label { font-weight:bold; margin-top:15px; display:block; }
input, textarea, select { width:100%; padding:10px; margin-top:5px; }
button { margin-top:20px; width:100%; padding:12px; background:#28a745; color:#fff; border:none; }
.success { background:#d4edda; padding:10px; margin-bottom:15px; }
.error { background:#f8d7da; padding:10px; margin-bottom:15px; }
</style>
</head>

<body>
<div class="container">
<h1>Loan Application Form</h1>

<?php if ($success) echo "<div class='success'>$success</div>"; ?>
<?php if ($error) echo "<div class='error'>$error</div>"; ?>

<form method="post" enctype="multipart/form-data">

<label>Farmer Name</label>
<input type="text" name="name" required>

<label>Contact Number</label>
<input type="text" name="contact" required>

<label>Address</label>
<textarea name="address" required></textarea>

<label>NID Number</label>
<input type="text" name="nid" required>

<label>Loan Amount</label>
<input type="number" name="loan_amount" required>

<label>Bank Account Number</label>
<input type="text" name="bank_account" required>

<label>Upload Photo</label>
<input type="file" name="photo" required>

<label>Upload Signature</label>
<input type="file" name="signature" required>

<label>Farm Details</label>
<textarea name="farm_details" required></textarea>

<label>Reason for Loan</label>
<textarea name="loan_reason" required></textarea>

<label>Loan Period</label>
<select name="loan_period" required>
    <option value="">Select</option>
    <option>6 Months</option>
    <option>1 Year</option>
    <option>2 Years</option>
    <option>3 Years</option>
</select>

<button type="submit">Submit Loan Application</button>

</form>
</div>
</body>
</html>
