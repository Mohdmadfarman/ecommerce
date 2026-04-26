<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete User</title>
</head>

<body>

<?php
include_once("../product/config.php");

if(isset($_GET['id'])){

$id = $_GET['id'];

$stmt=$conn->prepare("delete from users where id=?");
$stmt->bind_param("i",$id);





if($stmt->execute()){
    header("location:show_user.php");
    exit();
}
else{
    echo "user not deleted";
}



?>



<?php
}
else{
echo "No ID received";
}

?>

</body>
</html>