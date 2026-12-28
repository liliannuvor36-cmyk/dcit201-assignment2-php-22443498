<?php
declare(strict_types=1);

// Name: Lilian Nuvor
// Student ID: 22443498
// Question 3 - Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment Method: %s\nAmount: GHS %.2f\nFee: GHS %.2f\nTotal: GHS %.2f\n",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.00;

echo "===== PAYMENT CHECKOUT =====\n";

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "---------------------------\n";

    $totalFees += $payment->getFee(200.00);
}

echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\n===== INVALID MOBILE MONEY TEST =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo "Payment created successfully.\n";
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}