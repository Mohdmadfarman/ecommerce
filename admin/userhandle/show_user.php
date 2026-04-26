<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>All Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

body{
background: linear-gradient(135deg,#1d2671,#c33764);
min-height:100vh;
}

.user-card{
background:white;
border-radius:15px;
padding:25px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

table{
border-radius:10px;
overflow:hidden;
}

.delete-btn{
transition:0.3s;
}

.delete-btn:hover{
transform:scale(1.1);
}

</style>

</head>

<body>

<div class="container py-5">

<!-- Back Button -->

<a href="../mystore.php" class="btn btn-light mb-4 shadow">
<i class="fa-solid fa-arrow-left"></i> Back
</a>

<div class="row">

<div class="col-md-10 m-auto">

<div class="user-card">

<h3 class="text-center mb-4 fw-bold text-primary">
<i class="fa-solid fa-users"></i> All Users Details
</h3>

<div class="table-responsive">

<table class="table table-hover align-middle text-center">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Contact</th>
<th>Password</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php

include_once("../product/config.php");

$stmt = $conn->prepare("SELECT * FROM users");
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows>0){

while($row = $result->fetch_assoc()){

echo "
<tr>

<td>$row[id]</td>

<td>
<i class='fa-solid fa-user text-primary'></i>
$row[username]
</td>

<td>
<i class='fa-solid fa-envelope text-success'></i>
$row[email]
</td>

<td>
<i class='fa-solid fa-phone text-warning'></i>
$row[contact_no]
</td>

<td>
<span class='badge bg-secondary'>Hidden</span>
</td>

<td>

<a href='delete_user.php?id={$row['id']}' class='text-decoration-none text-danger'>
<i class='fa-solid fa-trash'></i> Delete
</a>

</td>

</tr>
";
}

}else{

echo "<tr>
<td colspan='6'>
<div class='alert alert-danger'>
<i class='fa-solid fa-circle-exclamation'></i>
No Records Found
</div>
</td>
</tr>";

}

?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</body>
</html>