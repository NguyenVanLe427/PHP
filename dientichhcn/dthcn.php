
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tính diện tích hình chữ nhật</title>
</head>
<body>

    <h2>Tính diện tích hình chữ nhật</h2>

    <form action="" method="post">
        <label>Chiều dài:</label>
        <input type="number" name="chieudai" required>
        <br><br>

        <label>Chiều rộng:</label>
        <input type="number" name="chieurong" required>
        <br><br>

        <button type="submit">Tính diện tích</button>
    </form>

    <?php
        require_once 'xuly.php';
    ?>

</body>
</html>
