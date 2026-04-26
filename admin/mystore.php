<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: form/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
background: linear-gradient(135deg,#1d2671,#c33764);
height:100vh;
}

.dashboard-card{
transition:0.3s;
}

.dashboard-card:hover{
transform:scale(1.05);
box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

</style>

</head>

<body>

<nav class="navbar bg-dark">
<div class="container-fluid">

<a  class="navbar-brand text-light">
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


<div class="container py-5">

<h2 class="text-center text-white mb-5 fw-bold">
<i class="fa-solid fa-gauge-high"></i> Admin Dashboard
</h2>

<div class="row g-4 justify-content-center">


<div class="col-md-4">
<a href="product/index.php" class="text-decoration-none">

<div class="card dashboard-card text-center p-4 shadow-lg border-0">

<i class="fa-solid fa-plus fa-3x text-primary mb-3"></i>

<h4 class="fw-bold">Add Product</h4>

<p class="text-muted">Add new products to your store</p>

</div>

</a>
</div>


<div class="col-md-4">
<a href="userhandle/show_user.php" class="text-decoration-none">

<div class="card dashboard-card text-center p-4 shadow-lg border-0">

<i class="fa-solid fa-users fa-3x text-success mb-3"></i>

<h4 class="fw-bold">Manage Users</h4>

<p class="text-muted">View and manage registered users</p>

</div>

</a>
</div>


<div class="col-md-4">
<a href="orders.php" class="text-decoration-none">

<div class="card dashboard-card text-center p-4 shadow-lg border-0">

<i class="fa-solid fa-cart-shopping fa-3x text-danger mb-3"></i>

<h4 class="fw-bold">Orders</h4>

<p class="text-muted">Check all customer orders</p>

</div>

</a>
</div>

</div>

</div>

</body>
</html>