<?php
session_start();
include_once("../product/config.php");

if(isset($_POST['name'])){

 $username=$_POST['name'];
 $password=$_POST['password'];   

$stmt = $conn->prepare("SELECT * FROM admin WHERE username=? AND userpassword=?");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$result = $stmt->get_result();
// print_r($result);
if($result->num_rows > 0){
    $_SESSION['username']=$_POST['name'];


    echo "
    <script>
    alert('Login successfully');
    window.location.href='../mystore.php';
    </script>
    ";
   
}else{
    echo "
    <script>
    alert('Invalid Credential');
    window.location.href='login.php';
    </script>
    ";
}
}






?>