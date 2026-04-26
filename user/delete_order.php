<?php
session_start();
include_once("../admin/product/config.php");

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Login First'); window.location.href='form/login.php';</script>";
    exit();
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// security: check order belongs to user
$check = mysqli_query($conn, "SELECT * FROM orders WHERE id='$order_id' AND user_id='$user_id'");

if(mysqli_num_rows($check) > 0){

    // delete items first
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id='$order_id'");

    // delete order
    mysqli_query($conn, "DELETE FROM orders WHERE id='$order_id'");

    echo "<script>alert('Order Deleted'); window.location.href='view_order.php';</script>";

}else{
    echo "<script>alert('Invalid Request'); window.location.href='view_order.php';</script>";
}
?>