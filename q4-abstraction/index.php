<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 4

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$scores = [
    ["Student ID" => "22474129", "Name" => "Emmanuel Frimpong", "Lab Score" => 92],
    ["Student ID" => "22471002", "Name" => "Ama Mensah", "Lab Score" => 85],
    ["Student ID" => "22473045", "Name" => "Kwame Boateng", "Lab Score" => 78],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-23");
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-23");

echo "--- CSV Export ---\n";
echo $csvExporter->export($scores) . "\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($scores) . "\n\n";

$csvPath = saveReport($csvExporter, $scores, "lab_scores");
$mdPath = saveReport($mdExporter, $scores, "lab_scores");

echo "Saved CSV report to: " . $csvPath . "\n";
echo "Saved Markdown report to: " . $mdPath . "\n\n";

try {
    $report = new ReportExporter("Invalid", "2026-12-23");
} catch (Error $e) {
    echo "Caught abstract class instantiation: " . $e->getMessage() . "\n";
}
