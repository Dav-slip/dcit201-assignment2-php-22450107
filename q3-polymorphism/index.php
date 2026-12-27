<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 3

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n\n", $totalFees);

// Too short, and does not start with 0.
foreach (['024123', '2412345678'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
    } catch (InvalidArgumentException $e) {
        echo "$phone rejected: {$e->getMessage()}\n";
    }
}
