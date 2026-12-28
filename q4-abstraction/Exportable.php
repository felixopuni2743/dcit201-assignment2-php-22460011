<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 4: Abstraction - Exportable interface

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
