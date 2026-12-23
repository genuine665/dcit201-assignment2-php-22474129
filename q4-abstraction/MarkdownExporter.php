<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 4

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . "\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |\n";

        $separators = [];
        foreach ($columns as $col) {
            $separators[] = "---";
        }
        $separatorRow = "| " . implode(" | ", $separators) . " |";

        return $heading . $headerRow . $separatorRow;
    }

    protected function formatRow(array $row): string
    {
        $values = array_values($row);
        return "| " . implode(" | ", $values) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
