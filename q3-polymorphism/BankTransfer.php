<?php
declare(strict_types=1);

// Name: Lilian Nuvor
// Student ID: 22443498
// Question 3 - Polymorphism

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    private string $bankName;

    public function __construct(string $bankName)
    {
        $this->bankName = $bankName;
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}