<?php
session_start();
include_once("../admin/product/config.php");

// check login
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Login First'); window.location.href='form/login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">🧾 My Orders</h2>

<table class="table table-bordered text-center">

<thead class="table-dark">
<tr>
<th>Order ID</th>
<th>Total Price</th>
<th>Date</th>
<th>View</th>
<th>Delete</th>
</tr>
</thead>

<tbody>

<?php

$query = "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY id DESC";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>
<td>₹<?php echo $row['total_price']; ?></td>
<td><?php echo $row['created_at']; ?></td>

<td>
<a href="order_details_user.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">
View
</a>
</td>

<td>
<a href="delete_order.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" 
onclick="return confirm('Are you sure to delete this order?')">
Delete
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