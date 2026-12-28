<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 1

require "StudentRecord.php";

$student = new StudentRecord("22480142", "Alberta Owusu");

echo "Valid scores\n";
var_dump($student->addScore("DCIT 201", 35));
var_dump($student->addScore("DCIT 203", 78));
var_dump($student->addScore("MATH 223", 66));

echo "Rejected scores\n";
var_dump($student->addScore("DCIT 205", 105));
var_dump($student->addScore("DCIT 201", 50));
var_dump($student->addScore("dcit201", 60));

echo "Courses: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 223: " . $student->getGrade("MATH 223") . "\n";
echo "DCIT 207: " . $student->getGrade("DCIT 207") . "\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

try {
    echo $student->scores;
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
$student->setName("  Abena Owusu  ");
echo "Name: " . $student->getName() . "\n";
echo "DCIT 203 score: " . $student->getScore("DCIT 203") . "\n";
var_dump($student->addScore("DCIT 205", -5));

try {
    $bad = new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}