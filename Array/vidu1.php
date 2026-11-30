<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ví dụ mề mảng trong PHP</title>
</head>
<body>
    <?php
        $color = array("Red", "Green", "Blue", "Yellow");
        // foreach( $color as $color){
        //     echo $color . "<br>";        
        //     }

        // foreach ( $color as $key => $value){
        //     echo "Key: " . $key . ", Value: " . $value . "<br>";
        // }

        $couse = array(
    'FRONTEND' => array(
        'Title' => 'Khóa học lập trình Frontend online',
        'fee' => 1200000
    ),

    'PHP- MYSQL' => array(
        'Title' => 'Khóa học lập trình web PHP - MySQL',
        'fee' => 1800000
    )
);

foreach ($couse as $k => $v) {
    echo "{$k}<br/>";
    echo "--{$v['Title']}<br/>";
    echo "--{$v['fee']}<br/>";
}
    ?>
</body>
</html>