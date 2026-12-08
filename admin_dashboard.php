<?php
session_start();
include 'db_connect.php';

// Admin check
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// DELETE USER
if(isset($_GET['delete_user'])){
    $id = $_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit();
}

// ACCEPT COLD STORAGE OWNER
if(isset($_GET['accept_storage'])){
    $id = $_GET['accept_storage'];
    mysqli_query($conn, "UPDATE cold_storages SET status='approved' WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit();
}

// DELETE COLD STORAGE OWNER
if(isset($_GET['delete_storage'])){
    $id = $_GET['delete_storage'];
    mysqli_query($conn, "DELETE FROM cold_storages WHERE id=$id");
    header("Location: admin_dashboard.php");
    exit();
}

// FETCH DATA
$users_result = mysqli_query($conn, "SELECT * FROM users");
$storage_result = mysqli_query($conn, "SELECT * FROM cold_storages");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
body{font-family:Arial;background:#f4f6f8;padding:20px;}
h2{text-align:center;margin-top:20px;}

.tables{
    float:left;
    background:#2563eb;
    padding:8px 12px;
    margin-right:10px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    margin-bottom: 30px;
}
th,td{
    padding:10px;
    border:1px solid #ccc;
    text-align:center;
}
th{background:#2563eb;color:white;}
a{
    padding:6px 10px;
    color:white;
    text-decoration:none;
    border-radius:4px;
    display:inline-block;
    margin:2px;
}
.accept{background:green;}
.edit{background:#2196F3;}
.delete{background:red;}

.status-pending{color: orange; font-weight: bold;}
.status-approved{color: green; font-weight: bold;}

.logout{
    float:right;
    background:black;
    padding:8px 12px;
}
.top-bar{overflow: hidden; margin-bottom: 20px;}
</style>
</head>

<body>

<div class="top-bar">
    <a href="admin_tables.php" class="tables">Manage Tables</a>
    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- ১. কোল্ড স্টোরেজ আবেদন তালিকা (Accept Option) -->
<h2>Cold Storage Owners Approval List</h2>

<table>
<tr>
    <th>ID</th>
    <th>Storage Name</th>
    <th>Email</th>
    <th>District</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($storage = mysqli_fetch_assoc($storage_result)){ ?>
<tr>
    <td><?= $storage['id']; ?></td>
    <td><?= $storage['storage_name']; ?></td>
    <td><?= $storage['email']; ?></td>
    <td><?= $storage['district']; ?></td>
    <td>
        <span class="<?= $storage['status'] == 'pending' ? 'status-pending' : 'status-approved'; ?>">
            <?= strtoupper($storage['status']); ?>
        </span>
    </td>
    <td>
        <?php if($storage['status'] == 'pending'){ ?>
            <!-- Accept Button -->
            <a class="accept" 
               href="admin_dashboard.php?accept_storage=<?= $storage['id']; ?>"
               onclick="return confirm('Do you want to accept this storage owner?')">
               Accept
            </a>
        <?php } ?>

        <!-- Delete Button -->
        <a class="delete" 
           href="admin_dashboard.php?delete_storage=<?= $storage['id']; ?>"
           onclick="return confirm('Are you sure you want to delete?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>

<hr style="margin: 40px 0;">

<!-- ২. ইউজার বা সাধারণ কৃষকদের তালিকা -->
<h2>General Users List</h2>

<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php while($user = mysqli_fetch_assoc($users_result)){ ?>
<tr>
    <td><?= $user['id']; ?></td>
    <td><?= $user['fullname']; ?></td>
    <td><?= $user['email']; ?></td>
    <td>
        <a class="edit" href="edit_user.php?id=<?= $user['id']; ?>">Edit</a>
        <a class="delete" 
           href="admin_dashboard.php?delete_user=<?= $user['id']; ?>"
           onclick="return confirm('Are you sure?')">
           Delete
        </a>
    </td>
</tr>
<?php } ?>
</table>

</body>
</html>