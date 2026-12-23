<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (!preg_match('/^\d{12,19}$/D', $cardNumber)) {
            throw new InvalidArgumentException('Card number must be 12 to 19 digits.');
        }
    }

    public function getName(): string
    {
        // A negative start counts from the end of the string
        return 'Card ending ' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
