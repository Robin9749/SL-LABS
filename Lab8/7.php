<?php

class BankAccount {
    
    private $balance = 0;


    public function deposit($amount) {
        $this->balance += $amount;
    }

    
    public function withdraw($amount) {
        if ($amount <= $this->balance) {
            $this->balance -= $amount;
        } else {
            echo "Insufficient balance.<br>";
        }
    }

    
    public function getBalance() {
        return $this->balance;
    }
}


$account = new BankAccount();

$account->deposit(10000);
echo "Balance after deposit: Rs. " . $account->getBalance() . "<br>";

$account->withdraw(3000);
echo "Balance after withdrawal: Rs. " . $account->getBalance() . "<br>";

?>