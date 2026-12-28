<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 3: Polymorphism - test program

require_once __DIR__ . '/MobileMoney.php';

$momo = new MobileMoney(Network::MTN, '0241234567');
echo "{$momo->getName()}\n";
printf("Fee on GHS 200: GHS %.2f\n", $momo->getFee(200));

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Invalid number rejected: {$e->getMessage()}\n";
}
