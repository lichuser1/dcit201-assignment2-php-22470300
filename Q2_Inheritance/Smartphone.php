<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 2
class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        if ($storageGB <= 0) {
            throw new InvalidArgumentException('Storage must be greater than zero.');
        }
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGB} GB";
    }
}