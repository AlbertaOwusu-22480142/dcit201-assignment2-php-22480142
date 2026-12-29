<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 3

require_once "Network.php";
require_once "PaymentMethod.php";

class MobileMoney implements PaymentMethod
{
    private Network $network;
    private string $phone;

    public function __construct(Network $network, string $phone)
    {
        if (strlen($phone) != 10) {
            throw new InvalidArgumentException("Phone number must be 10 digits");
        }

        if (!ctype_digit($phone)) {
            throw new InvalidArgumentException("Phone number must contain only digits");
        }

        if (substr($phone, 0, 1) != "0") {
            throw new InvalidArgumentException("Phone number must start with 0");
        }

        $this->network = $network;
        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}