<?php
declare(strict_types=1);

// Name: Felix Opuni
// Student ID: 22460011
// Question 4: Abstraction - Timestampable trait

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
