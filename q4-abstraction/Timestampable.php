<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}