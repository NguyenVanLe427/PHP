<?php
    //Tạo class
    class Car{
        //Khai báo thuộc tính
        public $Color;
        public $Tocdo;

        //Khai báo hàm thành viên
        function printColor(){
            echo "Xe có màu: ". $this->Color;
        }
        function printTocdo(){
            echo "Xe có tốc độ: ". $this->Tocdo;

        }

        //Hàm constructor
        
    }

    // Khởi tạo đối tượng
    $CAR1 = new Car();
    //Gán giá trị cho thuộc tính
    $CAR1->Color = "Đỏ";
    $CAR1->Tocdo = "20km/h";

    $CAR1->printColor();
    $CAR1->printTocdo();
?>