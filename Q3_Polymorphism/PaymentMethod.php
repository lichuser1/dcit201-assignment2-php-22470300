<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 3
interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

