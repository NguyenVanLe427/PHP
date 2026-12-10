<?php
    $array = array("Nam","Cường","Lan","Dương","Vũ","Long","Phong","Thành");

    // foreach($array as $value){
    //     if(in_array($value = $_POST['nd'],$array)){
    //         echo "Có tồn tại" . $_POST['nd'] . " trong mảng";
    //     }else{
    //         echo "Không tồn tại" . $_POST['nd']. "trong mảng;"
    //     }
    // }
   if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nd = $_POST['nd'];
        if(in_array($nd,$array)){
            echo "Có tồn tại " . $nd . " trong mảng";
        }else{
            echo "Không tồn tại " . $nd. " trong mảng";
        }
   }
   
?>
    <p>Kết quả: <?php echo $kq; ?></p>

    <a href="index.php">Quay lại</a>