<?php
// Name: Nelson Amoako Yeboah | Student ID: 22442004 | Question: Q3
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111114242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.00;

echo "--- Checkout Summary (GHS 200.00 each) ---\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo sprintf("\nTotal of all fees: GHS %.2f\n\n", $totalFees);

// Invalid MobileMoney number check
try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo "Caught invalid MoMo number: {$e->getMessage()}\n";
}