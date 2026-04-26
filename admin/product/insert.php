<?php
include_once("config.php");

if(isset($_POST['submit'])){
    $ppname=$_POST['pname'];
    $pprice=$_POST['pprice'];
    $image_name=$_FILES['pimage']['name'];
    $image_location=$_FILES['pimage']['tmp_name'];
    $page=$_POST['pages'];
    

   if (move_uploaded_file($image_location,"upload_image/".$image_name)){
    echo "image upload";
      // Prepared Statement
        $stmt = $conn->prepare("INSERT INTO product (PName, PPrice, PImage, PCategory) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $ppname, $pprice, $image_name, $page);

        if($stmt->execute()){
            echo "Product Inserted Successfully";
            header("location:index.php");
            exit();
        } else {
            echo "Database Insert Failed";
        }

   }
   else{
    echo"Image upload failed";
   }

}


?>

