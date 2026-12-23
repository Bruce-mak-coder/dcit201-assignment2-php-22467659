<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        // A 0 followed by exactly 9 more digits
        if (!preg_match('/^0\d{9}$/D', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}
