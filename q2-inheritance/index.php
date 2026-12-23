<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

// A fixed date keeps the output the same every time the program runs
$today = '2026-12-24';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2500.00, 'PH-001', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\n--- Expiry check on $today ---\n";
foreach ([$rice, $milk] as $food) {
    $status = $food->isExpired($today) ? 'expired' : 'not expired';
    echo "{$food->getSku()}: $status\n";
}

echo "\n--- 10% discount on the phone ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo "New price: {$phone->getPrice()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% discount: {$e->getMessage()}\n";
}

try {
    new FoodItem('Bread', 15.00, 'FD-003', '31/12/2026');
} catch (InvalidArgumentException $e) {
    echo "Bad date: {$e->getMessage()}\n";
}

echo "\n--- Family tree ---\n";
echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";
