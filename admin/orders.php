<?php
session_start();
include_once("product/config.php");
if(!isset($_SESSION['username'])){
    header("location:form/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Orders</title>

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

<h2 class="text-center mb-4">📦 All Orders</h2>

<table class="table table-bordered text-center">

<thead class="table-dark">
<tr>
<th>Order ID</th>
<th>User ID</th>
<th>User Name</th>
<th>Total Price</th>
<th>Date</th>
<th>View Items</th>
</tr>
</thead>

<tbody>

<?php

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['user_id']; ?></td>
<td><?php echo $row['user_name']; ?></td>
<td>₹<?php echo $row['total_price']; ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>
<a href="order_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
View
</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='5'>No Orders Found</td></tr>";
}
?>

</tbody>
</table>

</div>

</body>
</html>