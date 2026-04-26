<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>
<?php include_once("coheader.php")     ?>
<body class="bg-secondary ">

   <div class="container">
        <div class="row">
            <div class="col-md-6 shadow bg-white font-monospace p-3 m-auto border border-primary mt-3">
      
    <form action="login1.php" method="Post" >
        <div class="mb-3">
  <p class="text-center fw-bold fs-3 text-warning">Login</p>
</div>
<!--  -->
  <div class="mb-3">
  <labelclass="form-label">Name</labelclass=>
  <input type="text" name="name" class="form-control"placeholder="Enter name" required>
</div>
<!--  -->
<div class="mb-3">
  <labelclass="form-label">Password</labelclass=>
  <input type="password" name="password"  class="form-control"placeholder="Enter password" required>
</div>
<!--  -->


 

<button class="bg-danger fs-5 fw-bold my-4 form-control text-white" name="login">Login</button>
    </form>
</div>
      </div>
    </div>
    
</body>
</html>