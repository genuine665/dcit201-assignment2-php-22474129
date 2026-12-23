<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 2

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-15");
$milk = new FoodItem("Fresh Milk 1L", 25.00, "FD-002", "2026-12-01");
$kettle = new ElectronicItem("Electric Kettle", 180.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A55", 4500.00, "SP-201", 24, 256);

echo "--- Product Summaries ---\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

$today = "2026-12-23";
echo "--- Expiry Check (Today: " . $today . ") ---\n";

if ($rice->isExpired($today)) {
    echo "Is Jasmine Rice expired? Yes\n";
} else {
    echo "Is Jasmine Rice expired? No\n";
}

if ($milk->isExpired($today)) {
    echo "Is Fresh Milk expired? Yes\n\n";
} else {
    echo "Is Fresh Milk expired? No\n\n";
}

echo "--- Applying 10% Discount to Smartphone ---\n";
$phone->applyDiscount(10.0);
echo $phone->getSummary() . "\n\n";

echo "--- Inheritance Checks ---\n";
if ($phone instanceof Product) {
    echo "Is SmartPhone instanceof Product? Yes\n";
} else {
    echo "Is SmartPhone instanceof Product? No\n";
}

echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
