<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 2
declare(strict_types=1);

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

    // Not final, because the subclasses add their own details to it
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %s', $this->name, $this->sku, number_format($this->price, 2));
    }

    // final: subclasses inherit this and cannot rewrite it
    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }

        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}
