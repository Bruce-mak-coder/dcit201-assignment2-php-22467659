<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// Works with any object that implements PaymentMethod
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
