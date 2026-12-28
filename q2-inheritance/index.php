<?php
declare(strict_types=1);

// Name: Lilian Nuvor
// Student ID: 22443498
// Question 2 - Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== FOOD ITEMS =====\n";

$food1 = new FoodItem("Milk", 25.00, "FD001", "2026-12-20");
$food2 = new FoodItem("Bread", 15.00, "FD002", "2027-01-15");

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";

echo "Milk expired: ";
var_dump($food1->isExpired("2026-12-28"));

echo "Bread expired: ";
var_dump($food2->isExpired("2026-12-28"));

echo "\n===== ELECTRONIC ITEM =====\n";

$electronic = new ElectronicItem("Laptop", 5500.00, "EL001", 24);
echo $electronic->getSummary() . "\n";

echo "\n===== SMARTPHONE =====\n";

$phone = new SmartPhone("Samsung Galaxy", 4500.00, "SP001", 24, 256);

echo $phone->getSummary() . "\n";

echo "\n===== APPLY DISCOUNT =====\n";

$phone->applyDiscount(10);

echo "New phone price: GHS " . $phone->getPrice() . "\n";
echo $phone->getSummary() . "\n";

echo "\n===== INHERITANCE TESTS =====\n";

echo "SmartPhone is a Product: ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: ";
echo get_parent_class(SmartPhone::class) . "\n";

echo "ElectronicItem is a Product: ";
var_dump($electronic instanceof Product);