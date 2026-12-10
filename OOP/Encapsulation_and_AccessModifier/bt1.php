<?php
    class BankAcount {
        private float $Balance = 0;

        public function deposit(float $amount): void {
            if($amount <= 0){
                throw new InvalidArgumentException("So tien phai lon hon 0");
            } else {
                $this->Balance += $amount;
            }
        }

        public function getBalance(): float {
            return $this->Balance;
        }
    }

    $Naptien = new BankAcount();
    $Naptien->deposit(50000);
    $sodu = $Naptien->getBalance();

    echo $sodu;
?>