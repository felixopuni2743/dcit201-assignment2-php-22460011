<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 2: Inheritance - test program

require_once __DIR__ . '/FoodItem.php';

$today = '2026-12-28';
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2026-12-20');

echo "Food items (checked on $today)\n";
foreach ([$rice, $milk] as $item) {
    $status = $item->isExpired($today) ? 'EXPIRED' : 'not expired';
    echo "{$item->getSummary()} [$status]\n";
}
