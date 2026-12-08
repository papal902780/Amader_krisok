<?php
session_start();
include('db_connect.php');

if (isset($_POST['update_btn']) && isset($_SESSION['storage_id'])) {
    $id = $_SESSION['storage_id'];
    $available_capacity = mysqli_real_escape_string($conn, $_POST['available_capacity']);

    $query = "UPDATE cold_storages SET available_capacity = '$available_capacity' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: profile.php?status=success");
        exit();
    } else {
        echo "আপডেট ব্যর্থ হয়েছে: " . mysqli_error($conn);
    }
} else {
    header("Location: profile.php");
    exit();
}
?>