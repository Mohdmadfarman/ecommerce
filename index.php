insert cart
<?php 
session_start(); 
$user_id = $_SESSION['user_id'];

if(!isset($_SESSION['data']))
{ 
    $_SESSION['data'] = []; 
} 

if(isset($_SESSION['name']))
{ 
    if(isset($_POST['submit']))
    { 
        $PId = $_POST['PId']; 
        $PName = $_POST['PName']; 
        $PPrice = $_POST['PPrice']; 
        $PNumber = $_POST['num']; 
        $PImage = $_POST['PImage']; 

        $check_product = array_column($_SESSION['data'],'PName'); 

        // print_r($check_product); 

        if(in_array($_POST['PName'],$check_product))
        { 
            echo "
            <script>
            alert('item already add in card');
            window.location.href='index.php';
            </script>
            "; 
        } 
        else
        { 
            $_SESSION['data'][] = [
                "PId" => $_POST['PId'], 
                "PName" => $_POST['PName'], 
                "PPrice" => $_POST['PPrice'], 
                "PNumber" => $_POST['num'], 
                "PImage" => $_POST['PImage']
            ];

            header("location:index.php"); 
            exit(); 
        } 

        echo "<pre>"; 
        print_r($_SESSION['data']); 
        echo "</pre>"; 
    }
    else
    { 
        echo "no data set"; 
    } 
}
else
{ 
    echo "
    <script>
    alert('login first ');
    window.location.href='form/login.php';
    </script>
    "; 
} 
?>

<!--  -->

cart.php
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

<a href="index.php" class="btn btn-primary mb-3">
<i class="fa fa-shopping-cart"></i> Continue Shopping
</a>

</div>

</div>

</body>
</html>


<!--  -->
index.php cart

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
  <?php
  include_once("header.php");

  ?>
    
</body>
</html>
<?php
include_once("../admin/product/config.php");

$stmt=$conn->prepare("select * from product");

$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_all(MYSQLI_ASSOC);
// echo "<pre>";

// print_r($data);
// echo "</pre>";

echo '<div class="d-flex flex-row flex-wrap justify-content-center gap-5  bg-secondary">';
foreach($data as $item){

?>
 
  
<div class="card mt-2 mb-2 shadow-lg p-3 bg-body rounded" style="box-shadow:0 5px 15px rgba(32, 184, 226, 0.89);width: 18rem" >
  <form action="insertCard.php" method="POST">
    <input type="hidden" name="PId"  value="<?php echo $item['Id']; ?>" id="">
  <img  src="../admin/product/upload_image/<?php echo $item['PImage']; ?>" class="card-img-top object-fit-cover" height="200px" alt="product">
  <input type="hidden" name="PImage" value="<?php echo $item['PImage']; ?>">
  
  <div class="card-body">
    <h5 class="card-title text-primary"><?php echo $item['PName']; ?></h5>
    <input type="text" hidden name="PName" value="<?= $item['PName']; ?>" readonly>
    <p class="card-text fs-5 fw-bold">Rs :<?php echo $item['PPrice']; ?></p>
     <input type="text" hidden name="PPrice" value="<?= $item['PPrice']; ?>" readonly>
    <input class="form-control w-50" name="num" type="number" min="1" max="10" value="1" placeholder="Quantity">
    <br>
   
    <button name="submit" class="btn btn-success">Add to card</button>
    </form>
  </div>
</div>


    
<?php
}
echo '</div>';
?>

