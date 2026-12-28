<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = new DateTimeImmutable('today');
$todayString = $today->format('Y-m-d');

$expiredFood = new FoodItem(
    'Jasmine Rice 5kg',
    120.00,
    'FD-001',
    $today->modify('-1 day')->format('Y-m-d')
);

$freshFood = new FoodItem(
    'Fresh Milk 1L',
    25.00,
    'FD-002',
    $today->modify('+1 day')->format('Y-m-d')
);

$electronic = new ElectronicItem(
    'Bluetooth Speaker',
    350.00,
    'EL-001',
    12
);

$phone = new SmartPhone(
    'Smartphone X',
    4200.00,
    'SP-001',
    24,
    256
);

echo "<pre>";

echo "Food items:\n";
echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";

echo "\nExpiry checks for {$todayString}:\n";
echo 'Jasmine Rice expired: '
    . var_export($expiredFood->isExpired($todayString), true) . "\n";
echo 'Fresh Milk expired: '
    . var_export($freshFood->isExpired($todayString), true) . "\n";

echo "\nElectronic item:\n";
echo $electronic->getSummary() . "\n";

echo "\nSmartphone before discount:\n";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "Smartphone after 10% discount:\n";
echo $phone->getSummary() . "\n";

echo "\nInheritance checks:\n";
echo 'SmartPhone instanceof Product: '
    . var_export($phone instanceof Product, true) . "\n";
echo 'SmartPhone parent class: ' . get_parent_class($phone) . "\n";
echo 'Parent class parent: '
    . get_parent_class(get_parent_class($phone)) . "\n";

echo "</pre>";
