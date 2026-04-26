<?php
session_start();

if(isset($_GET['id'])){

    $id = $_GET['id'];

   

   print_r($_SESSION['data']);

    $_SESSION['data'] = array_filter($_SESSION['data'], function($item) use ($id){
    return $item['PId'] != $id;
      });

    header("Location: card.php");

}
?>