<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 3

require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB"),
];

$allFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200) . "\n";
    $allFees = $allFees + $payment->getFee(200);
}

echo "Total fees: GHS " . number_format($allFees, 2) . "\n";

try {
    $wrongPayment = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}