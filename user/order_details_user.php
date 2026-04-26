<?php
session_start();
include_once("../admin/product/config.php");
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Login First'); window.location.href='form/login.php';</script>";
    exit();
}
$order_id = $_GET['id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">📦 Order Details</h2>

<table class="table table-bordered text-center">

<thead class="table-dark">
<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
</tr>
</thead>

<tbody>

<?php

$query = "SELECT * FROM order_items WHERE order_id = '$order_id'";
$result = mysqli_query($conn, $query);

$total = 0;

while($row = mysqli_fetch_assoc($result)){

$subtotal = $row['price'] * $row['quantity'];
$total += $subtotal;
?>

<tr>

<td>
<img src="../admin/product/upload_image/<?php echo $row['image']; ?>" width="80">
</td>

<td><?php echo $row['product_name']; ?></td>
<td>₹<?php echo $row['price']; ?></td>
<td><?php echo $row['quantity']; ?></td>
<td>₹<?php echo $subtotal; ?></td>

</tr>

<?php } ?>

</tbody>
</table>

<h4 class="text-end">Total: ₹<?php echo $total; ?></h4>

</div>

</body>
</html>