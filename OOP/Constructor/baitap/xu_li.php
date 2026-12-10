
<?php

class Student {

    public $Name;
    public $Age;

    function __construct($Name, $Age) {
        $this->Name = $Name;
        $this->Age = $Age;
    }

    function ShowInfor() {
        echo "Tên: " . $this->Name;
        echo "<br>";
        echo "Tuổi: " . $this->Age;
    }
}

// Lấy dữ liệu từ Form
$Name = $_POST["name"];
$Age = $_POST["age"];

// Tạo Object
$Student2 = new Student($Name, $Age);

// Gọi phương thức
$Student2->ShowInfor();

?>
