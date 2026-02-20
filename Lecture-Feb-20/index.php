<?php
require "Employee.php"

$emp = new Employee(300, "Faculty", "Gabriel", 32);
//echo $emp->introduce();
echo $emp->getInfo();


// class BankAccount{

// public $accountName;
// private $balance;

// function __construct($accountName, $balance) {
//     $this->accountName = $accountName;
//     $this->balance = $balance;

// }
// function accountName(){
//     return $this->accountName;
// }

// function getBalance() {
//     return $this->balance;
// }

// //balance + deposit amount
// function deposit($amount){
//     $this->balance += $amount;
//     Echo "Successfully Deposited . $amount<br>" . "Your current balance is: " . $this->balance . "<br>";
//     }

// // balance - withdraw amount
//     function withdraw($amount){
//         if ($this-> $balance > $amount) {
//             $this->balance -= $amount;
//             Echo "Successfully withdrawm ". $amount . "<br>";
//         } else {
//             Echo "insufficient Balance";
//         }
        
//     }

// }
// $account = new BankAccount("Rohan Viktor Villamil", 10000000);

// echo $account->accountName;
// echo "<br>";
// echo $account->balance;
// echo "<br>";
// $account->deposit(1000);
// echo "<br>";
// echo $account->balance;
// echo "<br>";
// $account->withdraw(200);
// echo "<br>";

// $JuanAccount = new BankAccount("Juan Dela Cruz", 5000);

// echo $account->accountName;
// echo "<br>";
// echo $account->balance;
// echo "<br>";
// $account->deposit(1000);
// echo "<br>";
// echo $account->balance;
// echo "<br>";
// $account->withdraw(200);
// echo "<br>";

?>