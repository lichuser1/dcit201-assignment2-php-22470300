<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 2
class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // This method must remain overridable because child classes add details.
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    // Inherited by every subclass; subclasses do not redefine this method.
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100 percent.');
        }

        $this->price -= $this->price * ($percent / 100);
    }
}