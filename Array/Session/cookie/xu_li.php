<?php
    $name = $_POST['name'];
    $email = $_POST['email'];
    $address = $_POST['address'];


    $infor = ($name . "-" . $email . "-" . $address);
    setcookie("user_info", $infor, time() + 3600, "/");


    header("Location: index.php");
    exit();
?>
