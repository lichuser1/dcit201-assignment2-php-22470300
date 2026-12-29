<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 2
$expiredFood = new FoodItem('Yoghurt', 12.50, 'FD-010', '2025-01-10');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$earbuds = new ElectronicItem('Wireless Earbuds', 250.00, 'EL-020', 12);
$phone = new SmartPhone('Nova Smartphone', 2400.00, 'EL-030', 24, 256);

foreach ([$expiredFood, $freshFood, $earbuds, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

$today = date('Y-m-d');
echo 'Yoghurt expired: ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . "\n";
echo 'Rice expired: ' . ($freshFood->isExpired($today) ? 'yes' : 'no') . "\n";

$phone->applyDiscount(10);
echo 'Phone after 10% discount: ' . $phone->getSummary() . "\n";
echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'SmartPhone parent class: ' . get_parent_class($phone) . "\n";
echo 'SmartPhone is indirectly a Product: ' . (is_subclass_of($phone, Product::class) ? 'yes' : 'no') . "\n";