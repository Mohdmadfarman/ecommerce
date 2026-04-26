<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

$stmt=$conn->prepare("select * from product where PCategory='laptop'");

$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_all(MYSQLI_ASSOC);
// echo "<pre>";

// print_r($data);
// echo "</pre>";

echo '<div class="d-flex flex-row flex-wrap justify-content-center gap-5  bg-secondary">';
foreach($data as $item){
  // $check_category=$item['PCategory'];

  // if(check_category==='Home'){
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

