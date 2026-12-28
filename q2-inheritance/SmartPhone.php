<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 2: Inheritance - SmartPhone class

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - {$this->storageGb}GB storage";
    }
}
