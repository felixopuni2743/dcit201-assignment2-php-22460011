<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 2: Inheritance - ElectronicItem class

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - {$this->warrantyMonths} months warranty";
    }
}
