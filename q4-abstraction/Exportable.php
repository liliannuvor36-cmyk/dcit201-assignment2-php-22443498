<?php
declare(strict_types=1);

// Name: Lilian Nuvor
// Student ID: 22443498
// Question 4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}