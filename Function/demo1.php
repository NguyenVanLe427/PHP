<?php
    function hien_thi($nd){
        $ht = "Xin chào " . $nd . "<br>";
        return $ht;
    }
    echo hien_thi("Những người anh em!!");
    
    function hien_thi2(){
        echo "Xin chào những người anh em!!";
    }
    hien_thi2();
    ?>