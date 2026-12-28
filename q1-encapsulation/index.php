<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 1

require "StudentRecord.php";

$student = new StudentRecord("22480142", "Alberta Owusu");

var_dump($student->addScore("DCIT 201", 35));
var_dump($student->addScore("DCIT 203", 105));
var_dump($student->addScore("DCIT 201", 50));
var_dump($student->addScore("dcit201", 60));