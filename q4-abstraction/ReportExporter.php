<?php
declare(strict_types=1);
// Name: Alberta Abena Dentaa Owusu
// Student ID: 22480142
// Question: 4

require_once "Exportable.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . "\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $text = $this->formatHeader(array_keys($rows[0])) . "\n";

        foreach ($rows as $row) {
            $text = $text . $this->formatRow($row) . "\n";
        }

        return $text . $this->formatFooter(count($rows)) . "\n";
    }
}