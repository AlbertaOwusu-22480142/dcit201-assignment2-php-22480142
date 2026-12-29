<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 4

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";

$students = [
    ["Name" => "Ama", "ID" => "11111111", "Score" => 85],
    ["Name" => "Kofi", "ID" => "22222222", "Score" => 72],
    ["Name" => "Esi", "ID" => "33333333", "Score" => 64],
];

$csv = new CsvExporter("Lab Scores", "2026-12-29");
$markdown = new MarkdownExporter("Lab Scores", "2026-12-29");

echo $csv->export($students) . "\n";
echo $markdown->export($students) . "\n";

echo "Saved: " . saveReport($csv, $students, "lab-scores") . "\n";
echo "Saved: " . saveReport($markdown, $students, "lab-scores") . "\n";

try {
    $report = new ReportExporter("Test", "2026-12-29");
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}