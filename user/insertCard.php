<?php 
session_start(); 

if(!isset($_SESSION['data']))
{ 
    $_SESSION['data'] = []; 
} 

if(isset($_SESSION['name']))
{ 
    if(isset($_POST['submit']))
    { 
        $PId = $_POST['PId']; 
        $PName = $_POST['PName']; 
        $PPrice = $_POST['PPrice']; 
        $PNumber = $_POST['num']; 
        $PImage = $_POST['PImage']; 

        $check_product = array_column($_SESSION['data'],'PName'); 

        // print_r($check_product); 

        if(in_array($_POST['PName'],$check_product))
        { 
            echo "
            <script>
            alert('item already add in card');
            window.location.href='index.php';
            </script>
            "; 
        } 
        else
        { 
            $_SESSION['data'][] = [
                "PId" => $_POST['PId'], 
                "PName" => $_POST['PName'], 
                "PPrice" => $_POST['PPrice'], 
                "PNumber" => $_POST['num'], 
                "PImage" => $_POST['PImage']
            ];

            header("location:index.php"); 
            exit(); 
        } 

        // echo "<pre>"; 
        // print_r($_SESSION['data']); 
        // echo "</pre>"; 
    }
    else
    { 
        echo "no data set"; 
    } 
}
else
{ 
    echo "
    <script>
    alert('login first ');
    window.location.href='form/login.php';
    </script>
    "; 
} 
?>