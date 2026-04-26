<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
  <a href="../mystore.php" class="m-3"><i class="fa-solid fa-arrow-left"></i></a>
    <div class="container">
        <div class="row">
            <div class="col-md-6 m-auto border border-primary mt-3">
      
    <form action="insert.php" method="Post" enctype="multipart/form-data">
        <div class="mb-3">
  <p class="text-center fw-bold fs-3 text-warning">Product Details</p>
</div>
<!--  -->
  <div class="mb-3">
  <labelclass="form-label">Product Name</labelclass=>
  <input type="text" name="pname" class="form-control"placeholder="Enter product name" required>
</div>
<!--  -->
<div class="mb-3">
  <labelclass="form-label">Product Price</labelclass=>
  <input type="text" name="pprice"  class="form-control"placeholder="Enter product price" required>
</div>
<!--  -->
<div class="mb-3">
  <labelclass="form-label">Add product image</labelclass=>
  <input type="file" name="pimage"  class="form-control" required>
</div>
<!--  -->
<div class="mb-3">
  <labelclass="form-label">Select page Category</labelclass=>
  <select class="form-select" name="pages" >
  <option value="Home">Home</option>
  <option value="Laptop">Laptop</option>
  <option value="Mobile">Mobile</option>
  <option value="Bag">Bag</option>
</select>
 
</div>
<button class="bg-danger fs-5 fw-bold my-4 form-control text-white" name="submit">Upload</button>
    </form>
</div>
      </div>
    </div>

    <!-- fetch data -->

    <div class="container ">
        <div class="row">
            <div class="col-md-8 m-auto">

       

 <table class="table border border-warning my-5 table-hover">
 <thead class="table-primary text-center text-white fs-5 font-monospace">
<tr>
  <th scope="col">Id</th>
  <th scope="col">Name</th>
  <th scope="col">Price</th>
  <th scope="col">Image</th>
  <th scope="col">Category</th>
  <th scope="col">Update</th>
  <th scope="col">Delete</th>
</tr>
</thead>
  
    <?php

include_once("config.php");

$stmt = $conn->prepare("SELECT * FROM product");
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows>0){


while($row = $result->fetch_assoc()){
    echo"
    <tr>
    <td>$row[Id]</td>
    <td>$row[PName]</td>
    <td>$row[PPrice]</td>
    <td><img src='upload_image/$row[PImage]' width='100'></td>
    <td>$row[PCategory]</td>
     <td><button class='border-0 rounded bg-warning text-white'>Update</button></td>
     <td>
   <a href='delete_item.php?id={$row['Id']}' class='text-decoration-none text-danger'>
<i class='fa-solid fa-trash'></i> Delete
</a>
</td>

    
</tr>
    
    ";
}}
else{
  echo "<h3 class='mt-3 text-center bg-danger font-monospace text-white p-2 rounded-3'>No Records Please Enter Records</h3>";
}

    ?>
  
  </tbody>
</table>
          </div>
        </div>
    </div>
</body>
</html>