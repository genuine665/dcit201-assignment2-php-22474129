<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 3

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4532015112830366"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$amount = 200.00;
$totalFees = 0.0;

echo "--- Checkout Summary (Amount: GHS 200.00) ---\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees = $totalFees + $method->getFee($amount);
}

$formattedTotalFees = number_format($totalFees, 2, '.', '');
echo "\nTotal of All Fees: GHS " . $formattedTotalFees . "\n\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught invalid mobile money number: " . $e->getMessage() . "\n";
}
