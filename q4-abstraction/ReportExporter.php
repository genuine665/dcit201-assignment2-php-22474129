<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 4

require_once 'Exportable.php';
require_once 'Timestampable.php';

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
        $timestamp = $this->stamp($this->date);
        return "Total records: " . $count . " | " . $timestamp;
    }

    final public function export(array $rows): string
    {
        $lines = [];
        $columns = [];

        if (count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }

        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $recordCount = count($rows);
        $lines[] = $this->formatFooter($recordCount);

        return implode("\n", $lines);
    }
}
