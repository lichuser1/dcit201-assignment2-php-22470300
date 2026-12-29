<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 3
class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException('Mobile money number must be 10 digits and start with 0.');
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value}) - {$this->phone}";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}