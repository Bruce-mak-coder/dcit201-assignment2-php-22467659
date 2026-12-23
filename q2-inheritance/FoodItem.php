<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $this->checkDate($expiryDate);
    }

    // A product is still good on its expiry date and expired from the next day
    public function isExpired(string $today): bool
    {
        $this->checkDate($today);

        // Y-m-d strings sort in the same order as the dates they stand for
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }

    private function checkDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $date);

        // Formatting it back catches impossible dates such as 2026-02-30
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Invalid date: $date. Use Y-m-d.");
        }
    }
}
