<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    
    $product = array(
        'SP1' => array('img'=>'sp1.png',
                        'name' => 'Áo dài',
                        'price'=> 500000,),
        'SP2' => array('img'=>'sp2.png',
                        'name' => 'Áo dài họa tiết',
                        'price'=> 300000,),
        'SP3' => array('img'=>'sp3.png',
                        'name' => 'Áo dài truyền thống',
                        'price'=> 300000,),  
        'SP4' => array('img'=>'sp4.png',
                        'name' => 'Áo dài hiện đại',
                        'price'=> 400000,),                             
    );
    //Thêm, sửa, xóa sp
    $product['sp5'] = array('img'=>'sp5.png',
                        'name' => 'Áo dài cách tân',
                        'price'=> 350000,);
    // unset($product['SP2']);
    $product['SP3']['price'] = 320000;
    echo "<div class='product-list'>";

    foreach($product as $k => $v){
        echo "<div class='pr'>";
        echo "<img src='" . $v['img'] . "' alt='" . $v['name'] . "'>";
        echo "<h3>" . $v['name'] . "</h3>";
        echo "<p>Giá: " . number_format($v['price']) . " VND</p>";
        echo "</div>";
    }

    echo "</div>";

   
    ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 30px;
        }

        .product-list {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .pr {
            width: 230px;
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .pr:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .pr img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 8px;
        }

        .pr h3 {
            font-size: 18px;
            margin: 15px 0 10px;
        }

        .pr p {
            color: #e74c3c;
            font-weight: bold;
            font-size: 16px;
        }
    </style>                 
</body>
</html>