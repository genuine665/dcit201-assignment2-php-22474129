<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 3

require_once 'PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $name = $method->getName();
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    $amountText = number_format($amount, 2, '.', '');
    $feeText = number_format($fee, 2, '.', '');
    $totalText = number_format($total, 2, '.', '');

    return "Method: " . $name
        . " | Amount: GHS " . $amountText
        . " | Fee: GHS " . $feeText
        . " | Total: GHS " . $totalText;
}
