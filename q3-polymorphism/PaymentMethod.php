<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}