<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-dark">
    <?php
    include_once("coheader.php");

    ?>
    <div class="container ">
        <div class="row ">
            <div class="col-md-5 bg-white shadow font-monospace border border-info m-auto mt-5 rounded-3 ">
                <p class="text-warning fs-3 fw-bold my-3 text-center">User Login</p>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" >
                    <div class="mb-2">
                        <label for="">User Name :</label>
                            <input type="text" placeholder="Enter User Name" class="form-control" name="name" required>
                    </div>
                    <!--  -->
                     
                    <!--  -->
                     
                    <!--  -->
                     <div class="mb-2">
                        <label for="">User Password:</label>
                            <input type="password" placeholder="Enter User Password" class="form-control" name="password" required>
                    </div>
                   
                    <!--  -->
                     <div class="mt-5 mb-4">
                       
                            <input type="submit" value="Login" name="login" class="form-control  bg-primary text-white fs-5">
                    </div>
                    <div class="d-flex justify-content-center gap-4">
                        <p>Don't have account?</p> <a class="text-decoration-none  text-primary rounded-3 " href="register.php">Register here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>


<!--  -->
<?php
session_start();
include_once("../../admin/product/config.php");

if(isset($_POST['login'])){

$name = $_POST['name'];
$password = $_POST['password'];

// get user
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s",$name);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

$row = $result->fetch_assoc();

if(password_verify($password,$row['password'])){
 
$_SESSION['user_id'] = $row['id'];
$_SESSION['name'] = $row['username'];
unset($_SESSION['data']); 

echo "
<script>
alert('Login succesfully');
window.location.href='../index.php';
</script>
";

}
else{

echo "
<script>
alert('Wrong Password');
window.location.href='login.php';
</script>
";

}

}
else{

echo "
<script>
alert('User not found');
window.location.href='login.php';
</script>
";

}

}
?>












?>