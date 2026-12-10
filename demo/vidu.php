<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $number = 1;
        $number2 = 2;

        $result = $number + $number2;

       

        echo "<p class = 'p'>Kết quả </p> $number + $number2 = $result";    
    ?>
    
    <style>
        body{
            text-align: center;
        }
        .p{
            color: red;
            font-size: 20px;
        }
    </style>
</body>
</html>