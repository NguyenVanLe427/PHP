<?php
    class Student{
        function __construct(
            public $ID,
            public $Name,
            public $Age
        ){

        }
    }

    $Student1 = new Student("1","Lễ","18");
    echo "Học sinh với ID " . $Student1->ID . " có tên là " . $Student1->Name . " năm nay " .
    $Student1->Age . " tuổi."

?>