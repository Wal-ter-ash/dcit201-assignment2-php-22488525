<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 3: Polymorphism

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

echo "--- Checkout ---" . PHP_EOL;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo PHP_EOL . "Total of all fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "--- Expected Failures ---" . PHP_EOL;

foreach (['024123', '2412345678'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
    } catch (InvalidArgumentException $e) {
        echo "$phone: {$e->getMessage()}" . PHP_EOL;
    }
}