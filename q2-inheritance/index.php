<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 2

require_once "FoodItem.php";
require_once "SmartPhone.php";

$rice = new FoodItem("Jasmine Rice 5kg", 120, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25, "FD-002", "2026-11-15");
$tv = new ElectronicItem("Samsung TV", 3500, "EL-001", 24);
$phone = new SmartPhone("Tecno Spark", 1500, "PH-001", 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "Is rice expired?\n";
var_dump($rice->isExpired("2026-12-29"));
echo "Is milk expired?\n";
var_dump($milk->isExpired("2026-12-29"));

$phone->applyDiscount(10);
echo "After 10% discount\n";
echo $phone->getSummary() . "\n";

echo "Is the phone a Product?\n";
var_dump($phone instanceof Product);
echo get_parent_class($phone) . "\n";
echo get_parent_class(get_parent_class($phone)) . "\n";