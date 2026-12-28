<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 3: Polymorphism

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$paymentMethods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('1234567890123456'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

echo '<pre>';

foreach ($paymentMethods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nInvalid mobile money number:\n";
try {
    new MobileMoney(Network::MTN, '241234567');
    echo "Unexpected: the number was accepted.\n";
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . $e->getMessage() . "\n";
}

echo '</pre>';