<?php

session_start();




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body >
  
    <nav class="navbar bg-dark ">
  <div class="container-fluid font-monospace">
    <a class="navbar-brand"><img src="../photo/logo.png" alt="" height="70px"></a>
  
     

     <div class="d-flex">
    <a href="index.php" class="text-warning text-decoration-none pe-2 "> <i class="fa-solid fa-house "></i> Home </a>
      <a href="card.php" class="text-warning text-decoration-none pe-2"><i class="fa-solid fa-cart-shopping"></i>Cart <?php 
            echo isset($_SESSION['data']) ? count($_SESSION['data']) : 0; ?> |</a>
      <span class="text-warning pe-2"><i class="fa-solid fa-user"></i>Hello, 
      <?php
      if(isset($_SESSION['name'])){
        echo $_SESSION["name"];
        echo"|";
         echo" <a href='view_order.php' class='text-warning text-decoration-none pe-2'><i class='fa-solid fa-bag-shopping'></i>Order</a>";
      //  
       echo" <a href='form/logout.php' class='text-warning text-decoration-none pe-2'><i class='fa-solid fa-arrow-right-to-bracket'></i>Logout</a>";
      }
      else{
         echo" <a href='form/login.php' class='text-warning text-decoration-none pe-2'><i class='fa-solid fa-arrow-right-to-bracket'></i>Login</a>";

      }


       ?>
    <!-- <a href="" class="text-warning text-decoration-none pe-2"><i class="fa-solid fa-arrow-right-to-bracket"></i>Login</a> -->
    <a href="../admin/mystore.php" class="text-warning text-decoration-none pe-2">Admin</a></span>
 
</nav>
</div>

<div class="bg-danger font-monosapce p-1 ">
  <ul class="list-unstyled d-flex justify-content-center fs-4 fw-bold ">
    <li><a href="index.php" class="text-decoration-none text-white fs-4 px-5">Home</a></li>
    <li><a href="laptop.php" class="text-decoration-none text-white fs-4 px-5">Laptop</a></li>
    <li><a href="mobile.php" class="text-decoration-none text-white fs-4 px-5">Mobile</a></li>
  
    <li><a href="bag.php" class="text-decoration-none text-white fs-4 px-5">Bags</a></li>
  </ul>
</div>



</body>
</html>