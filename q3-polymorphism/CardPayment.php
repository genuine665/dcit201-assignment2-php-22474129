<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 3

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);
        return "Card ending in " . $lastFour;
    }

    public function getFee(float $amount): float
    {
        $fee = $amount * 0.025;
        return round($fee, 2);
    }
}
