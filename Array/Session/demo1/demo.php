<?php
    session_start();

    $_SESSION['array'] = array(
        "sp1" => array("id" => 1, "img" => "sp1.png", "name" => "Áo giáp", "price" => 1000000,),
        "sp2" => array("id" => 2, "img" => "sp2.png", "name" => "Kiếm", "price" => 500000,),
        "sp3" => array("id" => 3, "img" => "sp3.png", "name" => "Mũ giáp", "price" => 700000,)
    );
?>

<h2>Danh sách sản phẩm</h2>

<?php
    foreach($_SESSION['array'] as $k => $v){
        echo "<div class='product'>";
        echo "<h3>Sản phẩm: </h3>";
        echo "ID: " . $v['id'] . "<br>";
        echo "Tên: " . $v['name'] . "<br>";
        echo "<p class='price'>Giá: " . number_format($v['price']) . " VNĐ</p>";
        echo "<img src='" . $v['img'] . "' alt='" . $v['name'] . "'>";
        echo "</div>";
    }
?>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        text-align: center;
    }

    .product {
        display: inline-block;
        width: 200px;
        padding: 15px;
        margin: 15px;
        background-color: white;
        border: 1px solid #ddd;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        text-align: left;
    }

    .product img {
        width: 100%;
        height: 150px;
        object-fit: contain;
        margin-top: 10px;
    }

    .product h3 {
        color: #333;
    }

    .price {
        color: #e63946;
        font-weight: bold;
    }
</style>