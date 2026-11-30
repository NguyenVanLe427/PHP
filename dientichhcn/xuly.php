
<?php

if (isset($_POST['chieudai']) && isset($_POST['chieurong'])) {

    $chieudai = $_POST['chieudai'];
    $chieurong = $_POST['chieurong'];

    $dientich = $chieudai * $chieurong;

    echo "Diện tích hình chữ nhật là: " . $dientich;

 
    if ($dientich > 50) {
        echo "<p style='color: red;'>Diện tích lớn hơn 50</p>";
    }
    else {
        echo "<p style='color: green;'>Diện tích không lớn hơn 50</p>";
    }


    // if ($dientich > 90){
    //     echo "Xuất sắc";
    // }else if ($dientich > 80){
    //     echo "Giỏi";
    // } else if ($dientich > 70){
    //     echo "Khá";
    // } else if ($dientich > 60){
    //     echo "Trung bình";
    // } else {
    //     echo "Yếu";
    // }

    switch (true) {
        case ($dientich > 90):
            echo "Xuất sắc";
            break;
        case ($dientich > 80):
            echo "Giỏi";
            break;
        case ($dientich > 70):
            echo "Khá";
            break;
        case ($dientich > 60):
            echo "Trung bình";
            break;
        default:
            echo "Yếu";
    }
} 

?>
