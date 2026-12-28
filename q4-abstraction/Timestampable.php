<?php
declare(strict_types=1);

// Name: Lilian Nuvor
// Student ID: 22443498
// Question 4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}