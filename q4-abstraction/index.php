<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 4: Abstraction - test program

require_once __DIR__ . '/CsvExporter.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Lab' => 'Lab 1', 'Score' => 85],
    ['Student' => 'Kofi Boateng', 'Lab' => 'Lab 1', 'Score' => 72],
    ['Student' => 'Esi Owusu', 'Lab' => 'Lab 1', 'Score' => 91],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
echo $csv->export($rows);
