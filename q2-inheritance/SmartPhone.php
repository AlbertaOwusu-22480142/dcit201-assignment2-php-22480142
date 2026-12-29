<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 2

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    private int $storage;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storage)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storage = $storage;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Storage: " . $this->storage . "GB";
    }
}