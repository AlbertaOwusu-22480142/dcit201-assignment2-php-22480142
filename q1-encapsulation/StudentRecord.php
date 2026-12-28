<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) != 8) {
            throw new InvalidArgumentException("ID must be 8 digits");
        }

        if (!ctype_digit($studentId)) {
            throw new InvalidArgumentException("ID must be 8 digits");
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name == "") {
            throw new InvalidArgumentException("Name cannot be empty");
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (strlen($courseCode) != 8) {
            return false;
        }

        $letters = substr($courseCode, 0, 4);
        $space = substr($courseCode, 4, 1);
        $numbers = substr($courseCode, 5, 3);

        if (!ctype_upper($letters)) {
            return false;
        }

        if ($space != " ") {
            return false;
        }

        if (!ctype_digit($numbers)) {
            return false;
        }

        if ($score < 0) {
            return false;
        }

        if ($score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }
        public function getScore(string $courseCode): ?float
    {
        if (!isset($this->scores[$courseCode])) {
            return null;
        }

        return $this->scores[$courseCode];
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) == 0) {
            return 0;
        }

        $total = array_sum($this->scores);
        return round($total / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F",
        };
    }
}