<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 2

declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

// A fixed date keeps the output the same every time it runs.
$today = '2026-12-27';
echo "\nExpiry check on $today\n";

foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount\n";
echo $phone->getSummary() . "\n";
echo 'New price: ' . number_format($phone->getPrice(), 2) . "\n\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "150% discount rejected: {$e->getMessage()}\n\n";
}

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";

// get_parent_class() goes up one level at a time.
$parent = get_parent_class($phone);
$grandparent = get_parent_class($parent);
echo "Parent of SmartPhone: $parent\n";
echo "Parent of $parent: $grandparent\n";
