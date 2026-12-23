<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
