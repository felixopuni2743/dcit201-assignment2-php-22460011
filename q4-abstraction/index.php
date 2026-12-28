<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 4: Abstraction - test program

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Lab' => 'Lab 1', 'Score' => 85],
    ['Student' => 'Kofi Boateng', 'Lab' => 'Lab 1', 'Score' => 72],
    ['Student' => 'Esi Owusu', 'Lab' => 'Lab 1', 'Score' => 91],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "CSV export\n";
echo $csv->export($rows);

echo "\nMarkdown export\n";
echo $markdown->export($rows);

echo "\nSaved files\n";
echo saveReport($csv, $rows, 'lab-scores') . "\n";
echo saveReport($markdown, $rows, 'lab-scores') . "\n";

echo "\nAbstract class test\n";
try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Blocked: {$e->getMessage()}\n";
}
