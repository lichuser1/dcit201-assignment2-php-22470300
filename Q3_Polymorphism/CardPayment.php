<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 3
class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}