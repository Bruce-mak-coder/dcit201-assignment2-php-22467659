<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    // parent here means ElectronicItem, which in turn calls Product
    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageGb}GB storage";
    }
}
