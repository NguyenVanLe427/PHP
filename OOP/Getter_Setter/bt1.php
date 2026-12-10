<?php
    class Student{
        private $Name;
        private $Age;
        private $GPA;
        

        public $SetName(string $Name){
            $this->Name = $Name;
        }
        public SetAge(int $Age): void{
            if( $Age >= 18 || $Age <= 30 ){
                throw new InvalidArgumentException("Tuổi phải lớn > 18 hoặc < 30");
            }else{
                $this->Age = $Age;
            }
            
        }
        public SetGPA(float $GPA): void {
          if( $GPA > 0|| $GPA <4 ){
                throw new InvalidArgumentException("GPA phải lớn hơn 0 va bé hơn 4");
            }else{
                $this->GPA = $GPA;
            }
        }

        public getName(){
            return $this.Name;
        }
        public getAge(){
            return $this.Age;
        }
        public getGPA(){
            return $this.GPA;
        }
    }
?>