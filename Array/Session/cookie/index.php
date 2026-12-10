<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h1>INFORMATION LOGIN</h1>
    <form action = "xu_ly.php" method = "post">
        <p>Full Name: </p>
        <input type = "text" name = "name">
        <p>Email: </p>
        <input type = "email" name = "email">
        <p>Address: </p>
        <input type = "Text" name = "address">

        <button type = "submit" name = "btn">Submit</button>

    </form>

    <div>
        <h2>thông tin khách hàng</h2>

        <?php
            echo $_COOKIE['user_info'];
        ?>

        <a href = "doc_cookie.php">Nhấn vào đây để xem thông tin</a>
    </div>
</body>
</html>