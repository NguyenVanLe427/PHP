<?php
    abstract class Payment{
        abstract public function pay($amount): void;

    }
    class VisaPayment extends Payment{
        public function pay($amount): void{
            echo "Thanh toán bằng Visa: $amount";
        }
    }
    class MomoPayment extends Payment{
        public function pay($amount): void{
            echo "Thanh toán bằng Ví MOMO: $amount";
        }
    }
    class PaypalPayment extends Payment{
        public function pay($amount): void{
            echo "Paypal paid: $amount";
        }
    }

    $amount = $_POST["sodu"];
    $vlue = $_POST["method"];

    if($vlue == "VS"){
        $Thanh_toan = new VisaPayment();

    }elseif ($vlue == "MM"){
        $Thanh_toan = new MomoPayment();

    }elseif ($vlue == "PP"){
        $Thanh_toan = new PaypalPayment();
    }

    $Thanh_toan->Pay($amount);
?>
<style>
     body {
            font-family: Arial;
            background-color: #eaf2f8;
            text-align: center;
            
        }

</style>
