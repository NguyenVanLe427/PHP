<?php
session_start();

// Khởi tạo mảng nếu chưa tồn tại
if (!isset($_SESSION['array'])) {
    $_SESSION['array'] = array();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm</title>
</head>
<body>

    <form action="xu_ly.php" method="post">
        <p>Tên sản phẩm:</p>
        <input type="text" name="name">

        <p>Giá sản phẩm:</p>
        <input type="number" name="price">

        <button type="submit" name="btn">Thêm sản phẩm</button>
    </form>

    <h3>Danh sách sản phẩm</h3>

    <ul>
        <?php
        foreach ($_SESSION['array'] as $sp) {
            echo "<li>";
            echo "Tên: " . $sp['name'] . " - ";
            echo "Giá: " . number_format($sp['price']) . " VNĐ";
            echo "</li>";
        }
        ?>
    </ul>

</body>
</html>