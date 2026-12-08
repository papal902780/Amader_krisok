<?php session_start();
include "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Amader_Krisok | Fertilizer Order</title>
    <style>
        body{font-family:Arial;background:#f4f8f4}
        h1{text-align:center;color:#2e7d32}
        .container{width:90%;margin:auto}
        table{
            width:100%;
            background:#fff;
            border-collapse:collapse;
            margin-bottom:20px;
        }
        th,td{
            padding:10px;
            border:1px solid #ddd;
            text-align:center;
        }
        th{background:#c8e6c9}
        img{width:60px;height:60px;border-radius:5px}
        .farmer-form{
            background:#e8f5e9;
            padding:20px;
            border-radius:10px;
        }
        input,textarea,select{
            width:100%;
            padding:8px;
            margin:6px 0;
        }
        button{
            background:#2e7d32;
            color:white;
            padding:10px 20px;
            border:none;
            cursor:pointer;
            width:100%;
        }
    </style>
</head>
<body>

<h1> Fertilizer & Pesticide Order Form</h1>

<div class="container">

<form action="order.php" method="post">

<h2> Select Products</h2>

<table>
<tr>
    <th>Select</th>
    <th>Image</th>
    <th>Product Name</th>
    <th>Description</th>
    <th>Quantity</th>
</tr>

<tr>
    <td><input type="checkbox" name="product[Urea][select]"></td>
    <td><img src="fimages/urea.jpg"></td>
    <td>Urea</td>
    <td>Nitrogen Fertilizer</td>
    <td><input type="number" name="product[Urea][qty]" min="1" placeholder="Kg"></td>
</tr>

<tr>
    <td><input type="checkbox" name="product[TSP][select]"></td>
    <td><img src="fimages/TSP.jpg"></td>
    <td>TSP</td>
    <td>Phosphate Fertilizer</td>
    <td><input type="number" name="product[TSP][qty]" min="1" placeholder="Kg"></td>
</tr>

<tr>
    <td><input type="checkbox" name="product[MOP][select]"></td>
    <td><img src="fimages/mop.jpg"></td>
    <td>MOP</td>
    <td>Potassium Fertilizer</td>
    <td><input type="number" name="product[MOP][qty]" min="1" placeholder="Kg"></td>
</tr>

<tr>
    <td><input type="checkbox" name="product[Imidacloprid][select]"></td>
    <td><img src="fimages/imidacloprid.jpg"></td>
    <td>Imidacloprid</td>
    <td>Insecticide</td>
    <td><input type="number" name="product[Imidacloprid][qty]" min="1" placeholder="ml"></td>
</tr>

<tr>
    <td><input type="checkbox" name="product[Mancozeb][select]"></td>
    <td><img src="fimages/mancozeb.jpg"></td>
    <td>Mancozeb</td>
    <td>Fungicide</td>
    <td><input type="number" name="product[Mancozeb][qty]" min="1" placeholder="gm"></td>
</tr>
</table>

<h2> Farmer Information</h2>

<div class="farmer-form">
    <input type="text" name="name" placeholder="Farmer Name" required>
    <textarea name="address" placeholder="Address" required></textarea>
    <input type="text" name="nid" placeholder="NID Number" required>

    <select name="bank" required>
        <option value="">Service Charge (Select Banking System)</option>
        <option>bKash</option>
        <option>Nagad</option>
        <option>Bank Account</option>
    </select>

    <!-- Added Transaction ID -->
    <input type="text" name="transaction_id" placeholder="Transaction ID" required>

    <button type="submit">Submit Order</button>
</div>


</form>
</div>

</body>
</html>
