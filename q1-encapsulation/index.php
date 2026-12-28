<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 1: Encapsulation - test program

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22460011', '  Felix Opuni  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

try {
    new StudentRecord('1234', 'Test Student');
} catch (InvalidArgumentException $e) {
    echo "Bad ID rejected: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}
