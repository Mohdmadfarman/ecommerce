<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-dark">
    <?php
    include_once("coheader.php");


?>

    <div class="container ">
        <div class="row ">
            <div class="col-md-5 bg-white shadow font-monospace border border-info m-auto mt-2 rounded-3 ">
                <p class="text-warning fs-3 fw-bold my-3 text-center">User Register</p>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" >
                    <div class="mb-2">
                        <label for="">User Name :</label>
                            <input type="text" placeholder="Enter User Name" class="form-control" name="name" required>
                    </div>
                    <!--  -->
                     <div class="mb-2">
                        <label for="">User Mail :</label>
                            <input type="mail" placeholder="Enter User Mail" class="form-control" name="mail" required>
                    </div>
                    <!--  -->
                     <div class="mb-2">
                        <label for="">User Contact No :</label>
                            <input type="phone" placeholder="Enter User Contact No" class="form-control" name="contact" required>
                    </div>
                    <!--  -->
                     <div class="mb-2">
                        <label for="">User Password:</label>
                            <input type="password" placeholder="Enter User Password" class="form-control" name="password" required>
                    </div>
                    <!--  -->
                     <div class="mb-2">
                        <label for="">User Confirm Password:</label>
                            <input type="password" placeholder="Enter User Confirm Password" class="form-control" name="cpassword" required>
                    </div>
                    <!--  -->
                     <div class="mb-3">
                       
                            <input type="submit" value="Register" name="register" class="form-control  bg-primary text-white fs-5">
                    </div>
                     <div class="d-flex justify-content-center gap-4">
                        <p>If you have account already?</p> <a class="text-decoration-none  text-primary rounded-3 " href="login.php">Login here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
</body>
</html>


<!--  -->
<?php
include_once("../../admin/product/config.php");

if(isset($_POST['register'])){

$name = $_POST['name'];
$email = $_POST['mail'];
$contact = $_POST['contact'];
$password = $_POST['password'];
$confirm = $_POST['cpassword'];


// 1️⃣ Check password match
if($password !== $confirm){
     echo "
<script>
alert('Password and confirm password not match');
window.location.href='register.php';
</script>
";

      exit();
}


// 2️⃣ Check user already exist
$stmt = $conn->prepare("SELECT * FROM users WHERE email=? or username=?");
$stmt->bind_param("ss",$email,$name);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows > 0){

   echo "
     <script>
       alert('User already registered');
       window.location.href='register.php';
       </script>
     ";
    exit();

}
else{

    // 3️⃣ Password hash
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username,email,contact_no,password) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$name,$email,$contact,$hash);
    $stmt->execute();

    

      echo "
<script>
       alert('User registered successfully');
        window.location.href='login.php';
       </script>
";

      header("location:login.php");
      exit();

}

}












?>