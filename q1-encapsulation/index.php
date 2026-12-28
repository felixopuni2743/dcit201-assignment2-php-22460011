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

function showAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code with score $score: $result\n";
}

echo "\nAdding scores\n";
showAdd($record, 'DCIT 201', 82.5);
showAdd($record, 'DCIT 203', 74);
showAdd($record, 'MATH 223', 47);
showAdd($record, 'DCIT 205', 120);
showAdd($record, 'DCIT 201', 90);
showAdd($record, 'dcit205', 60);

echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses recorded: {$record->getCourseCount()}\n";

echo "\nAverage and grades\n";
$emptyRecord = new StudentRecord('12345678', 'Test Student');
echo "Average with no scores: {$emptyRecord->getAverage()}\n";
echo "Average: {$record->getAverage()}\n";
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 299'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

echo "\nProtected data\n";
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Access blocked: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Change blocked: {$e->getMessage()}\n";
}
