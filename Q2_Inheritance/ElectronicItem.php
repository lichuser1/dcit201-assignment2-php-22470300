<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 2
class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);

        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
    }
}
