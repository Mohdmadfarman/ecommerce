<?php

session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>


<div class="m-4">
    <div class="d-flex bg-primary justify-content-between p-3 ">
<h2 class="text-center  text-white font-monospace">🛒 My Cart</h2>
<a href="index.php" class="text-white fs-5 fw-bold text-decoration-none">Home |<i class="fa-solid fa-house"></i></a>
    </div>

<table class="table table-bordered text-center">

<thead class="table-dark">

<tr>
<th>Image</th>
<th>Name</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Remove</th>
</tr>

</thead>

<tbody>

<?php

$total = 0;

if(isset($_SESSION['data'])){
    

foreach($_SESSION['data'] as $item){

$subtotal = $item['PPrice'] * $item['PNumber'];
$total += $subtotal;

?>

<tr>

<td>
<img src="../admin/product/upload_image/<?php echo $item['PImage']; ?>" width="80">
</td>

<td class="fw-bold font-monospace"><?php echo $item['PName']; ?></td>

<td class="fw-bold font-monospace">₹<?php echo $item['PPrice']; ?></td>

<td class="fw-bold font-monospace"><?php echo $item['PNumber']; ?></td>


<td class="fw-bold font-monospace">₹<?php echo $subtotal; ?></td>
<td><a class="fs-4" href="RemoveCard.php?id=<?php echo $item['PId'];?>"><i class="fa-solid fa-circle-xmark"></i></a></td>

</tr>

<?php
}
}
else{

echo "<tr class='text-dark'><td colspan='5'>Cart is Empty</td></tr>";

}

?>

</tbody>

</table>

<div class="text-end">
<?php
if ($total>0) {
    echo "<h4 >Total Price : ₹ $total</h4>";
}
else{
echo "<h3 class='text-danger text-center bg-warning font-monospace p-2 fw-bold '><td colspan='5'>Cart is Empty</td><i class='fa-regular fa-hourglass'></i></h3>";
}
?>

</div>

<div class="text-center mt-4">
<!--  -->
<?php
if(count($_SESSION['data']) >0 ){

    echo "
<form class='d-flex justify-content-end' action='place_order.php' method='POST'>
    <button class='btn btn-success m-4 '> Place Order</button>
</form>";
}
?>

<a href="index.php" class="btn btn-primary mb-3">
<i class="fa fa-shopping-cart"></i> Continue Shopping
</a>

</div>

</div>

</body>
</html>