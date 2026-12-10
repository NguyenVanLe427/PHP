<?php
session_start();

$name = $_POST['name'];
$price = $_POST['price'];

// Thêm sản phẩm vào mảng Session
array_push($_SESSION['array'], array(
    "name" => $name,
    "price" => $price
));

array_pop($_SESSION['array']);

// // Quay lại trang giao diện
header("Location: UI.php");
exit();
?>