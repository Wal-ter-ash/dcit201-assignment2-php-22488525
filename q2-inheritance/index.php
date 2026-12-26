<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 2: Inheritance

declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 150.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 1800.00, 'PH-001', 24, 128);

echo "--- Summaries ---" . PHP_EOL;

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

echo PHP_EOL . "--- Expiry check ---" . PHP_EOL;

$today = '2026-12-26';

foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'not expired';
    echo "{$food->getSku()} on $today: $status" . PHP_EOL;
}

echo PHP_EOL . "--- 10% discount on the phone ---" . PHP_EOL;

$phone->applyDiscount(10);
echo $phone->getSummary() . PHP_EOL;
echo "New price: GHS " . number_format($phone->getPrice(), 2) . PHP_EOL;

echo PHP_EOL . "--- Inheritance check ---" . PHP_EOL;

echo "Phone is a Product: " . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;

echo PHP_EOL . "--- Expected Failures ---" . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Bad discount: {$e->getMessage()}" . PHP_EOL;
}

try {
    new FoodItem('Bread', 15.00, 'FD-003', '31-12-2026');
} catch (InvalidArgumentException $e) {
    echo "Bad date: {$e->getMessage()}" . PHP_EOL;
}