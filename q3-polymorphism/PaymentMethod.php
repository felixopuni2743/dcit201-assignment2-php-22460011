<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 3: Polymorphism - PaymentMethod interface

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
