<?php
session_start();
include 'db_connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['table'])){
    header("Location: admin_tables.php");
    exit();
}

$table = $_GET['table'];

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM $table WHERE id=$id");
    header("Location: manage_table.php?table=$table");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM $table");
$columns = mysqli_fetch_fields($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Table</title>
<style>
table{border-collapse:collapse;width:100%;}
th,td{border:1px solid #ccc;padding:8px;text-align:center;}
th{background:#2563eb;color:white;}
a{padding:4px 8px;color:white;text-decoration:none;}
.edit{background:green;}
.delete{background:red;}


.logout{
    float:right;
    background:black;
    padding:8px 12px;
}
</style>
</head>
<body>

<a href="logout.php" class="logout">Logout</a>

<h2>Table: <?= $table; ?></h2>

<table>
<tr>
<?php foreach($columns as $col){ ?>
    <th><?= $col->name; ?></th>
<?php } ?>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
<?php foreach($row as $value){ ?>
    <td><?= $value; ?></td>
<?php } ?>
<td>
    <a class="edit" href="edit_any.php?table=<?= $table; ?>&id=<?= $row['id']; ?>">Edit</a>
    <a class="delete" href="?table=<?= $table; ?>&delete=<?= $row['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>
