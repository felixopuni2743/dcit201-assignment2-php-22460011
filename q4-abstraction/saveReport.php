<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 4: Abstraction - saveReport function

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "output/$basename.{$e->getFileExtension()}";
    file_put_contents(__DIR__ . "/$path", $e->export($rows));

    return $path;
}
