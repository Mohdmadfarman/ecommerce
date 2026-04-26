<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete User</title>
</head>

<body>

<?php
include_once("config.php");

if(isset($_GET['id'])){

$id = $_GET['id'];

$stmt=$conn->prepare("delete from product where id=?");
$stmt->bind_param("i",$id);





if($stmt->execute()){
    header("location:index.php");
    exit();
}
else{
    echo "Product not deleted";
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