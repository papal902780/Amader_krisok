<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$tables = mysqli_query($conn, "SHOW TABLES");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Tables</title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:20px;}
a{display:block;padding:10px;margin:5px 0;background:#2563eb;color:white;text-decoration:none;width:200px;}

.logout{
    float:right;
    background:black;
    padding:8px 12px;
}
</style>

</head>
<body>
<a href="logout.php" class="logout">Logout</a>
<h2>Database Tables</h2>

<?php while($t = mysqli_fetch_array($tables)){ ?>
    <a href="manage_table.php?table=<?= $t[0]; ?>">
        <?= $t[0]; ?>
    </a>
<?php } ?>

</body>
</html>
