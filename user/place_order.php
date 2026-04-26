<?php
session_start();
include_once("../admin/product/config.php"); // path check karo

// check login
if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Login First'); window.location.href='form/login.php';</script>";
    exit();
}
$user_name=$_SESSION['name'];
$user_id = $_SESSION['user_id'];

// check cart
if(!isset($_SESSION['data']) || count($_SESSION['data']) == 0){
    echo "<script>alert('Cart is Empty'); window.location.href='card.php';</script>";
    exit();
}

$cart = $_SESSION['data'];

// calculate total
$total = 0;
foreach($cart as $item){
    $total += $item['PPrice'] * $item['PNumber'];
}

// insert into orders
$stmt = $conn->prepare("INSERT INTO orders (user_id,user_name, total_price) VALUES (?, ?,?)");
$stmt->bind_param("isi", $user_id,$user_name, $total);

if($stmt->execute()){

    $order_id = $stmt->insert_id;

    // insert items
    foreach($cart as $item){

        $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, image) VALUES (?, ?, ?, ?, ?, ?)");

        $stmt2->bind_param(
            "iisiss",
            $order_id,
            $item['PId'],
            $item['PName'],
            $item['PPrice'],
            $item['PNumber'],
            $item['PImage']
        );

        $stmt2->execute();
    }

    // clear cart
    unset($_SESSION['data']);

    echo "<script>alert('✅ Order Placed Successfully'); window.location.href='index.php';</script>";

}else{
    echo "<script>alert('❌ Order Failed'); window.location.href='cart.php';</script>";
}
?>