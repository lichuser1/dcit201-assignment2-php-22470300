<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 3
$paymentMethods = [
    new MobileMoney(Network::MTN, '0245617890'),
    new CardPayment('5399881122334491'),
    new CashPayment(),
    new BankTransfer('Ecobank Ghana'),
];

$totalFees = 0.0;
foreach ($paymentMethods as $method) {
    echo checkout($method, 200.00) . "\n";
    $totalFees += $method->getFee(200.00);
}
echo 'Total of all fees: GHS ' . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $error) {
    echo 'Invalid mobile money number rejected: ' . $error->getMessage() . "\n";
}