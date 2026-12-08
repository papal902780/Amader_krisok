<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

$table = $_GET['table'];
$id    = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM $table WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $set = [];
    foreach($_POST as $key=>$value){
        if($key != 'update'){
            $set[] = "$key='$value'";
        }
    }
    $setStr = implode(",", $set);
    mysqli_query($conn, "UPDATE $table SET $setStr WHERE id=$id");
    header("Location: manage_table.php?table=$table");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<style>
form{width:400px;margin:auto;}
input{width:100%;padding:8px;margin:6px 0;}
button{padding:10px;width:100%;background:#2563eb;color:white;border:none;}

.logout{
    float:right;
    background:black;
    padding:8px 12px;
}
</style>
</head>
<body>
<a href="logout.php" class="logout">Logout</a>
<h2>Edit: <?= $table; ?></h2>

<form method="POST">
<?php foreach($data as $key=>$value){ ?>
    <?php if($key != 'id'){ ?>
        <label><?= $key; ?></label>
        <input type="text" name="<?= $key; ?>" value="<?= $value; ?>">
    <?php } ?>
<?php } ?>
<button name="update">Update</button>
</form>

</body>
</html>
