<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 2: Inheritance - test program

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-12-20');
$speaker = new ElectronicItem('Bluetooth Speaker', 350.00, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone X1', 2500.00, 'SP-001', 24, 128);

echo "Food items (checked on $today)\n";
foreach ([$rice, $milk] as $item) {
    $status = $item->isExpired($today) ? 'EXPIRED' : 'not expired';
    echo "{$item->getSummary()} [$status]\n";
}

echo "\nElectronics\n";
echo "{$speaker->getSummary()}\n";
echo "{$phone->getSummary()}\n";

echo "\nPhone after a 10% discount\n";
$phone->applyDiscount(10);
echo "{$phone->getSummary()}\n";

echo "\nClass relationships\n";
echo 'SmartPhone is an ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'SmartPhone is a FoodItem: ' . ($phone instanceof FoodItem ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class($speaker) . "\n";
