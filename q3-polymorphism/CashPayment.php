<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 3: Polymorphism - CashPayment class

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
