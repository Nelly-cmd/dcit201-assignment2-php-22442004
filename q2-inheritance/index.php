<?php
// Name: Nelson Amoako Yeboah | Student ID: 22442004 | Question: Q2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-28';

$expiredFood = new FoodItem('Milk 1L', 25.00, 'FD-001', '2026-11-15');
$freshFood   = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$blender     = new ElectronicItem('Binatone Blender', 350.00, 'EL-010', 12);
$phone       = new SmartPhone('Samsung Galaxy A15', 2200.00, 'SP-101', 24, 128);

echo "--- Product Summaries ---\n";
echo $expiredFood->getSummary() . "\n";
echo $freshFood->getSummary() . "\n";
echo $blender->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "--- Expiry Checks (Today: $today) ---\n";
echo "Milk expired? " . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Rice expired? " . ($freshFood->isExpired($today) ? 'Yes' : 'No') . "\n\n";

echo "--- Discount on SmartPhone (10%) ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n\n";

echo "--- Inheritance Checks ---\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";