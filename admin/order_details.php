<?php
session_start();
include_once("product/config.php");
if(!isset($_SESSION['username'])){
    header("location:form/login.php");
    exit();
}

$order_id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar bg-dark">
<div class="container-fluid">

<a href="mystore.php" class="navbar-brand text-light">
<h1>Mystore</h1>
</a>

<div class="d-flex align-items-center gap-2">

<i class="fa-solid fa-circle-user text-white"></i>

<h5 class="text-warning mb-0">
Hello, <?php echo $_SESSION['username']; ?> |
</h5>

<i class="fa-solid fa-arrow-right-from-bracket text-light"></i>

<a href="form/logout.php" class="text-warning text-decoration-none">Logout |</a>

<a href="../user/index.php" class="text-warning text-decoration-none">Userpanel</a>

</div>

</div>
</nav>


<!--  -->

<div class="container mt-5">

<h2 class="text-center mb-4">🧾 Order Details</h2>

<table class="table table-bordered text-center">

<thead class="table-dark">
<tr>
<th>Image</th>
<th>Product Name</th>
<th>Price</th>
<th>Quantity</th>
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
<img src="product/upload_image/<?php echo $row['image']; ?>" width="80">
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